<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Center;
use App\Models\Group;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{



public function index(Request $r)
{
    $supervisorId = auth()->id();

    // مراكز المشرف الحالي
    $centerIds = Center::where('supervisor_id', $supervisorId)->pluck('id');

    // الاستعلام الأساسي مع تقييد المراكز + العلاقات
    $q = Attendance::query()
        ->whereHas('group', fn($qq) => $qq->whereIn('center_id', $centerIds))
        ->with([
            'student:id,name', // اتركها كما هي — العلاقة موجودة عندك
            'group:id,name,center_id,teacher_id',
            'group.center:id,name',
            'group.teacher:id,name',
        ]);

    // فلاتر
    $q->when($r->filled('date_from'), fn($qq) => $qq->whereDate('date', '>=', $r->date_from))
      ->when($r->filled('date_to'),   fn($qq) => $qq->whereDate('date', '<=', $r->date_to))
      ->when($r->filled('status') && $r->status !== 'all', fn($qq) => $qq->where('status', $r->status))
      ->when($r->filled('center_id'), fn($qq) => $qq->whereHas('group', fn($gx) => $gx->where('center_id', $r->center_id)))
      ->when($r->filled('group_id'),  fn($qq) => $qq->where('group_id', $r->group_id))
      ->when($r->filled('student_id'),fn($qq) => $qq->where('student_id', $r->student_id))
      ->when($r->filled('q'),         fn($qq) => $qq->where('notes', 'like', '%'.$r->q.'%'));

    // ترتيب
    $q->orderByDesc('date')->orderBy('group_id');

    // نتيجة
    $attendances = $q->paginate(25)->withQueryString();

    // القوائم للفلترة (مقيّدة بمراكز المشرف)
    $centers = Center::whereIn('id', $centerIds)
        ->orderBy('name')->pluck('name', 'id');

    $groups = Group::whereIn('center_id', $centerIds)
        ->when($r->filled('center_id'), fn($qq) => $qq->where('center_id', $r->center_id))
        ->orderBy('name')->pluck('name', 'id');

    $StudentModel = class_exists(\App\Models\Student::class) ? \App\Models\Student::class
                  : (class_exists(\Modules\Student\Entities\Student::class) ? \Modules\Student\Entities\Student::class
                  : \App\Models\User::class);

    // IDs الطلاب ضمن نطاق مراكز المشرف (يمكن تقييدها بالمركز/المجموعة المختارة لتصغير القائمة)
    $studentIds = Attendance::whereHas('group', fn($gx) => $gx->whereIn('center_id', $centerIds))
        ->when($r->filled('center_id'), fn($qq) => $qq->whereHas('group', fn($gx) => $gx->where('center_id', $r->center_id)))
        ->when($r->filled('group_id'),  fn($qq) => $qq->where('group_id', $r->group_id))
        ->distinct()
        ->pluck('student_id');

    $students = $StudentModel::whereIn('id', $studentIds)
        ->orderBy('name')
        ->limit(1000)
        ->pluck('name', 'id');

    return view('supervisor.attendances.index', compact('attendances', 'centers', 'groups', 'students'));
}



public function create()
{
    $supervisorId = auth()->id();

    // المجموعات التابعة لمراكز المشرف + تحميل اسم المركز والطلاب
    $groups = Group::whereHas('center', fn ($q) => $q->where('supervisor_id', $supervisorId))
        ->with(['center:id,name', 'students:id,name'])
        ->orderBy('name')
        ->get();

    // نحضّر بيانات مبسطة للـJS في الـBlade لتجنّب تعقيد @json
    $groupsData = $groups->map(fn($g) => [
        'id'       => $g->id,
        'name'     => $g->name,
        'students' => $g->students->map(fn($s) => [
            'id'   => $s->id,
            'name' => $s->name,
        ])->values(),
    ])->values();

    return view('supervisor.attendances.create', compact('groups', 'groupsData'));
}

public function store(Request $request)
{
    // 1) التحقق من المدخلات (يدعم إدخال مفرد أو records[])
    $data = $request->validate([
        'group_id' => ['required','integer','exists:groups,id'],
        'date'     => ['required','date'],

        // إدخال مفرد:
        'student_id' => ['nullable','integer','exists:users,id','required_without:records'],
        'status'     => ['nullable','in:present,absent,late,excused','required_with:student_id'],
        'notes'      => ['nullable','string','max:1000'],

        // إدخال جماعي:
        'records'              => ['nullable','array','min:1','required_without:student_id'],
        'records.*.student_id' => ['required_with:records','integer','exists:users,id'],
        'records.*.status'     => ['required_with:records','in:present,absent,late,excused'],
        'records.*.notes'      => ['nullable','string','max:1000'],
    ]);

    // 2) تأكيد أن المجموعة ضمن مراكز المشرف الحالي
    $group = Group::with(['center','students:id'])->findOrFail($data['group_id']);
    abort_unless($group->center && $group->center->supervisor_id === auth()->id(), 403);

    // 3) تجهيز السجلات (مفرد أو جماعي)
    $records = !empty($data['records'])
        ? $data['records']
        : [[
            'student_id' => $data['student_id'],
            'status'     => $data['status'],
            'notes'      => $data['notes'] ?? null,
        ]];

    // تأكد أن الطلاب فعلاً ضمن هذه المجموعة
    $groupStudentIds = $group->students->pluck('id')->all();
    foreach ($records as $r) {
        if (! in_array((int)$r['student_id'], $groupStudentIds, true)) {
            return back()
                ->withErrors(['records' => 'يوجد طالب غير مُسجّل في هذه المجموعة.'])
                ->withInput();
        }
    }

    // 4) إنشاء/تحديث الحضور ببساطة (منع التكرار لنفس student+group+date)
    foreach ($records as $r) {
        Attendance::updateOrCreate(
            [
                'student_id' => (int)$r['student_id'],
                'group_id'   => (int)$data['group_id'],
                'date'       => $data['date'],
            ],
            [
                'status'     => $r['status'],
                'notes'      => $r['notes'] ?? null,
            ]
        );
    }

    return redirect()
        ->route('supervisor.attendances.index')
        ->with('success', 'تم حفظ الحضور بنجاح.');
}

}

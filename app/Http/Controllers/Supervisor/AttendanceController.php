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



    public function index()
    {
        $supervisorId = auth()->id();

        // احضر كل المراكز التي يشرف عليها المستخدم الحالي
        $centerIds = Center::where('supervisor_id', $supervisorId)->pluck('id');

        // احضر سجلات الحضور التابعة لمجموعات مراكز المشرف فقط
        $attendances = Attendance::query()
            ->whereHas('group', function ($q) use ($centerIds) {
                $q->whereIn('center_id', $centerIds);
            })
            ->with([
                'student:id,name',
                'group:id,name,center_id,teacher_id',
                'group.center:id,name',
                'group.teacher:id,name',
            ])
            ->latest('date')
            ->paginate(25);

        return view('supervisor.attendances.index', compact('attendances'));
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

<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Group;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // عرض سجلات الحضور الخاصة بمجموعات المعلّم الحالي
    public function index()
    {
        $teacherId = auth()->id();

        $attendances = Attendance::query()
            ->whereHas('group', fn ($q) => $q->where('teacher_id', $teacherId))
            ->with([
                'student:id,name',
                'group:id,name,center_id,teacher_id',
                'group.center:id,name',
            ])
            ->latest('date')
            ->paginate(25);

        return view('teacher.attendances.index', compact('attendances'));
    }

    // صفحة إنشاء الحضور (تعرض مجموعات المعلّم وطلابها)
    public function create()
    {
        $teacherId = auth()->id();

        $groups = Group::where('teacher_id', $teacherId)
            ->with(['center:id,name','students:id,name'])
            ->orderBy('name')
            ->get();

        // بيانات مبسّطة للـ JS في الـ Blade (لمنع مشاكل @json المعقّدة)
        $groupsData = $groups->map(fn($g) => [
            'id'       => $g->id,
            'name'     => $g->name,
            'students' => $g->students->map(fn($s) => [
                'id'   => $s->id,
                'name' => $s->name,
            ])->values(),
        ])->values();

        return view('teacher.attendances.create', compact('groups','groupsData'));
    }

    // حفظ/تحديث الحضور (سجل مفرد أو إدخال جماعي)
    public function store(Request $request)
    {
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

        // تأكيد أن المجموعة تخص المعلّم الحالي
        $group = Group::with(['students:id'])->findOrFail($data['group_id']);
        abort_unless((int)$group->teacher_id === auth()->id(), 403);

        // تجهيز السجلات: إمّا records[] أو تحويل الإدخال المفرد إلى سجل واحد
        $records = !empty($data['records'])
            ? $data['records']
            : [[
                'student_id' => $data['student_id'],
                'status'     => $data['status'],
                'notes'      => $data['notes'] ?? null,
            ]];

        // تأكد أن كل طالب ضمن هذه المجموعة فعلاً
        $groupStudentIds = $group->students->pluck('id')->all();
        foreach ($records as $r) {
            if (! in_array((int)$r['student_id'], $groupStudentIds, true)) {
                return back()
                    ->withErrors(['records' => 'يوجد طالب غير مُسجّل في هذه المجموعة.'])
                    ->withInput();
            }
        }

        // إنشاء/تحديث الحضور (منع التكرار بنفس student+group+date)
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
            ->route('teacher.attendances.index')
            ->with('success', 'تم حفظ الحضور بنجاح.');
    }
}

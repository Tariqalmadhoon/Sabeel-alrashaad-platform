<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Events\NotificationCreated;       // الحدث اللي هنعرّفه تحت


use App\Models\Notification;              // موديل جدولك (read=0/1)
use App\Models\User;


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
        'status'     => ['nullable','in:present,absent,excused','required_with:student_id'],
        'notes'      => ['nullable','string','max:1000'],

        // إدخال جماعي:
        'records'              => ['nullable','array','min:1','required_without:student_id'],
        'records.*.student_id' => ['required_with:records','integer','exists:users,id'],
        'records.*.status'     => ['required_with:records','in:present,absent,excused'],
        'records.*.notes'      => ['nullable','string','max:1000'],
    ]);

    // نجلب المجموعة + الطلاب + المركز والمشرف (مرّة واحدة)
    $group = \App\Models\Group::with([
        'students:id',
        'center:id,name,supervisor_id',
        'center.supervisor:id,name',
    ])->findOrFail($data['group_id']);

    // تأكيد أن المجموعة تخص المعلّم الحالي
    abort_unless((int) $group->teacher_id === auth()->id(), 403);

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
        if (! in_array((int) $r['student_id'], $groupStudentIds, true)) {
            return back()
                ->withErrors(['records' => 'يوجد طالب غير مُسجّل في هذه المجموعة.'])
                ->withInput();
        }
    }

    // إنشاء/تحديث الحضور (منع التكرار بنفس student+group+date)
    foreach ($records as $r) {
        \App\Models\Attendance::updateOrCreate(
            [
                'student_id' => (int) $r['student_id'],
                'group_id'   => (int) $data['group_id'],
                'date'       => $data['date'],
            ],
            [
                'status'     => $r['status'],
                'notes'      => $r['notes'] ?? null,
            ]
        );
    }

    // === إشعار فوري للمشرف الخاص بالمجموعة ===
    $teacher = $request->user();
    $supervisorId = $group->center->supervisor_id
        ?? optional($group->center->supervisor)->id
        ?? optional($teacher->center)->supervisor_id
        ?? null;

    if ($supervisorId) {
        $notif = \App\Models\Notification::create([
            'user_id'         => (int) $supervisorId,             // المستلِم = المشرف
            'title'           => 'تم رفع سجل حضور',
            'message'         => 'قام المعلّم ' . ($teacher->name ?? '—')
                                . ' بإضافة سجل حضور للمجموعة: ' . ($group->name ?? '')
                                . ' بتاريخ ' . (\Carbon\Carbon::parse($data['date'])->toDateString()),
            'type'            => 'attendance_submitted',
            'read'            => 0,                                // غير مقروء
            'notifiable_type' => \App\Models\Group::class,         // نربطها بالمجموعة (سياقي وآمن)
            'notifiable_id'   => (int) $group->id,                 // مهم: ليس null
            // لو عندك عمود url في جدول notifications فعّله:
            // 'url'          => route('supervisor.attendances.index', ['group_id' => $group->id, 'date' => $data['date']]),
        ]);

        // بثّ فوري (بدون Queue) على قناة user.{id}
        broadcast(new \App\Events\NotificationCreated([
            'notification_id' => $notif->id,
            'title'           => $notif->title,
            'message'         => $notif->message,
            'type'            => $notif->type, // attendance_submitted
            'created_at'      => optional($notif->created_at)->toDateTimeString(),
            // 'url'          => $notif->url ?? route('supervisor.attendances.index'),
        ], (int) $supervisorId))->toOthers();
    }

    return redirect()
        ->route('teacher.attendances.index')
        ->with('success', 'تم حفظ الحضور بنجاح.');
}



      public function edit(Attendance $attendance)
    {
        // السماح فقط إن كان السجل ضمن مجموعة تخص المعلّم الحالي
        abort_unless(
            $attendance->group && (int) $attendance->group->teacher_id === auth()->id(),
            403
        );

        // حالات الحضور للعرض في الـ select
        $labels = [
            'present' => 'حاضر',
            'absent'  => 'غائب',
            'excused' => 'بعذر',
        ];

        return view('teacher.attendances.edit', compact('attendance', 'labels'));
    }

    // حفظ التعديلات
    public function update(Request $request, Attendance $attendance)
    {
        abort_unless(
            $attendance->group && (int) $attendance->group->teacher_id === auth()->id(),
            403
        );

        // يمكنك السماح بتعديل التاريخ أيضاً (اختياري). هنا سمّحنا بتعديله.
        $data = $request->validate([
            'date'   => ['required', 'date'],
            'status' => ['required', 'in:present,absent,excused'],
            'notes'  => ['nullable', 'string', 'max:1000'],
        ]);

        // ضمان عدم تكرار السجل لنفس الطالب+المجموعة+التاريخ (إن غيّر التاريخ)
        $duplicate = Attendance::query()
            ->where('student_id', $attendance->student_id)
            ->where('group_id',   $attendance->group_id)
            ->where('date',       $data['date'])
            ->where('id', '<>',   $attendance->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors(['date' => 'يوجد سجل حضور لنفس الطالب في نفس اليوم ضمن هذه المجموعة.'])
                ->withInput();
        }

        $attendance->update([
            'date'   => $data['date'],
            'status' => $data['status'],
            'notes'  => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('teacher.attendances.index')
            ->with('success', 'تم تحديث سجل الحضور بنجاح.');
    }

    // الحذف
    public function destroy(Attendance $attendance)
    {
        abort_unless(
            $attendance->group && (int) $attendance->group->teacher_id === auth()->id(),
            403
        );

        $attendance->delete();

        return redirect()
            ->route('teacher.attendances.index')
            ->with('success', 'تم حذف سجل الحضور.');
    }
}

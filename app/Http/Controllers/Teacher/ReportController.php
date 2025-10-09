<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Group;
use App\Models\Center;
use App\Models\User; // <-- مهم لاستخدام User::where
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ReportSubmitted;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $teacher = Auth::user();
        $reports = Report::where('teacher_id', $teacher->id)
            ->latest()->paginate(15);

        return view('teacher.reports.index', compact('reports'));
    }

    public function create()
    {
        $teacher = Auth::user();

        // مجموعات المعلم داخل مركزه فقط
        $groups = Group::query()
            ->where('center_id', $teacher->center_id)
            ->where(function($q) use ($teacher){
                // إن كان عندك عمود teacher_id في groups
                $q->where('teacher_id', $teacher->id);
                // أو إن كان عندك جدول تعيينات آخر، استبدل الشرط حسب علاقتك
            })
            ->orderBy('name')
            ->get();

        // لا نعرض قائمة مراكز للمعلم؛ مركزه ثابت
        $center = Center::find($teacher->center_id);

        return view('teacher.reports.create', [
            'groups' => $groups,
            'center' => $center,
        ]);
    }

    public function store(Request $r)
    {
        $teacher  = Auth::user();
        $centerId = $teacher->center_id; // نفرضه من الحساب

        $r->validate([
            'title'        => 'required|string|max:255',
            'type'         => 'required|in:weekly,monthly,incident,term',
            'body'         => 'nullable|string',
            'period_start' => 'nullable|date',
            'period_end'   => 'nullable|date|after_or_equal:period_start',
            'group_id'     => 'nullable|exists:groups,id',
            // انتبه: لا نتحقق من center_id لأننا لا نقبله أصلاً
        ]);

        // تأكيد أن group_id (إن وُجد) تعود للمعلم وفي نفس المركز
        $groupId = $r->group_id;
        if ($groupId) {
            $group = Group::findOrFail($groupId);
            abort_unless($group->center_id == $centerId, 403, 'هذه المجموعة ليست ضمن مركزك');
            // لو عندك عمود teacher_id في groups:
            abort_unless(($group->teacher_id ?? $teacher->id) == $teacher->id, 403, 'هذه المجموعة ليست ضمن مسؤوليتك');
        }

        $report = Report::create([
            'teacher_id'   => $teacher->id,
            'center_id'    => $centerId,      // نفرض المركز هنا
            'group_id'     => $groupId,
            'type'         => $r->type,
            'title'        => $r->title,
            'body'         => $r->body,
            'period_start' => $r->period_start,
            'period_end'   => $r->period_end,
            'status'       => 'pending',
            'submitted_at' => now(),
        ]);

        // إشعار مشرفي نفس المركز فقط
        User::where('role', 'supervisor')
            ->where('center_id', $centerId)
            ->get()
            ->each(fn($sup) => $sup->notify(new ReportSubmitted($report)));

        return redirect()->route('teacher.reports.index')
            ->with('success','تم إرسال التقرير بنجاح وهو الآن قيد المراجعة.');
    }

    public function show(Report $report)
    {
        // Policy (اختياري): $this->authorize('view', $report);
        abort_unless($report->teacher_id === Auth::id(), 403);
        return view('teacher.reports.show', compact('report'));
    }
}

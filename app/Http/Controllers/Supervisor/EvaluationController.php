<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Evaluation;
use App\Models\Group;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $supervisor = auth()->user();

        // مركز المشرف (لو عندك center()->id أو center_id مباشرة)
        $centerId = optional($supervisor->center)->id ?? $supervisor->center_id;

        // *** المعلّمون التابعون لهذا المركز ***
        $teacherIds = Group::where('center_id', $centerId)
            ->whereNotNull('teacher_id')
            ->pluck('teacher_id')
            ->unique()
            ->values();

        // الطلاب التابعون لهذا المركز (عبر مجموعات المركز)
        $studentIds = Enrollment::whereIn('group_id', function ($q) use ($centerId) {
                $q->select('id')->from('groups')->where('center_id', $centerId);
            })
            ->pluck('student_id')->unique()->values();

        // قوائم الفلاتر (للهيدر)
        $teachers = User::whereIn('id', $teacherIds)->orderBy('name')->get();
        $students = User::whereIn('id', $studentIds)->orderBy('name')->get();
        $groups   = Group::where('center_id', $centerId)->orderBy('name')->get();

        // *** الاستعلام الأساسي للتقييمات ***
        $query = Evaluation::with(['student:id,name','teacher:id,name'])
            ->whereIn('teacher_id', $teacherIds)
            ->whereIn('student_id', $studentIds);

        // فلاتر البحث
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('group_id')) {
            // حرّف بالطلاب داخل هذه المجموعة فقط
            $groupStudentIds = Enrollment::where('group_id', $request->group_id)->pluck('student_id');
            $query->whereIn('student_id', $groupStudentIds);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }

        $evaluations = $query->orderByDesc('date')->orderByDesc('id')->paginate(15);

        // إحصائيات سريعة للمركز
        $base = Evaluation::whereIn('teacher_id', $teacherIds)->whereIn('student_id', $studentIds);
        $total = (clone $base)->count();
        $avg_tajweed = round((clone $base)->avg('tajweed'), 1);
        $avg_mem     = (clone $base)->avg('memorization');
        $avg_rev     = (clone $base)->avg('revision');
        $avg_mem_rev = round((($avg_mem ?? 0) + ($avg_rev ?? 0)) / 2, 1);
        $attendance_week = (clone $base)
            ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('attendance');

        return view('supervisor.evaluation.index', compact(
            'evaluations','teachers','students','groups',
            'total','avg_tajweed','avg_mem_rev','attendance_week'
        ));
    }

    // (اختياري) تصدير CSV بناءً على الفلاتر الحالية
  public function export(Request $request)
{
    $supervisor = auth()->user();
    $centerId = optional($supervisor->center)->id ?? $supervisor->center_id;

    $teacherIds = \App\Models\Group::where('center_id', $centerId)
        ->whereNotNull('teacher_id')->pluck('teacher_id')->unique()->values();

    $studentIds = \App\Models\Enrollment::whereIn('group_id', function ($q) use ($centerId) {
        $q->select('id')->from('groups')->where('center_id', $centerId);
    })->pluck('student_id')->unique()->values();

    $q = \App\Models\Evaluation::with(['student:id,name','teacher:id,name'])
        ->whereIn('teacher_id', $teacherIds)
        ->whereIn('student_id', $studentIds);

    foreach (['teacher_id','student_id','type'] as $f) {
        if ($request->filled($f)) $q->where($f, $request->$f);
    }
    if ($request->filled('group_id')) {
        $groupStudentIds = \App\Models\Enrollment::where('group_id', $request->group_id)->pluck('student_id');
        $q->whereIn('student_id', $groupStudentIds);
    }
    if ($request->filled('from')) $q->whereDate('date','>=',$request->from);
    if ($request->filled('to'))   $q->whereDate('date','<=',$request->to);

    $rows = $q->orderBy('date')->get(['date','type','tajweed','memorization','revision','attendance','notes','student_id','teacher_id']);

    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="center-evaluations.csv"',
    ];

    return response()->stream(function () use ($rows) {
        $out = fopen('php://output', 'w');
        fputcsv($out, ['date','type','tajweed','memorization','revision','attendance','notes','student','teacher']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r->date, $r->type, $r->tajweed, $r->memorization, $r->revision, $r->attendance,
                $r->notes, optional($r->student)->name, optional($r->teacher)->name
            ]);
        }
        fclose($out);
    }, 200, $headers);
}



}

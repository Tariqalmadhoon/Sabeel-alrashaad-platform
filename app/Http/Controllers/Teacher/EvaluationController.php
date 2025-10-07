<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $teacherId = auth()->id();

        // الطلاب التابعون للمعلّم (من مجموعاته)
        $students = User::where('role', 'student')
            ->whereHas('groupsAsStudent', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->orderBy('name')
            ->get();

        // الاستعلام الأساسي مع العلاقات
        $query = Evaluation::with('student')
            ->where('teacher_id', $teacherId);

        // فلاتر
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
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

        // النتائج
        $evaluations = $query->orderByDesc('date')->orderByDesc('id')->paginate(10);

        // إحصائيات سريعة (لنفس المعلّم)
        $base = Evaluation::where('teacher_id', $teacherId);
        $total = (clone $base)->count();
        $avg_tajweed  = round((clone $base)->avg('tajweed'), 1);
        $avg_mem      = (clone $base)->avg('memorization');
        $avg_rev      = (clone $base)->avg('revision');
        $avg_mem_rev  = round((($avg_mem ?? 0) + ($avg_rev ?? 0)) / 2, 1);
        $attendance_week = (clone $base)
            ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('attendance'); // لو attendance = 0/1

        return view('teacher.evaluations.index', compact(
            'evaluations', 'students', 'total', 'avg_tajweed', 'avg_mem_rev', 'attendance_week'
        ));
    }

    public function store(Request $request)
{
    $data = $this->validatedData($request);
    $data['teacher_id'] = auth()->id();

    // أي حقل فاضي نخليه 0
    foreach (['tajweed','memorization','revision','attendance'] as $field) {
        if (!isset($data[$field]) || $data[$field] === null || $data[$field] === '') {
            $data[$field] = 0;
        }
    }

    Evaluation::create($data);

    return back()->with('success', 'تم إضافة التقييم بنجاح');
}


public function update(Request $request, $id)
{
    $evaluation = Evaluation::where('teacher_id', auth()->id())->findOrFail($id);

    $data = $this->validatedData($request);

    // أي حقل فاضي نخليه 0
    foreach (['tajweed','memorization','revision','attendance'] as $field) {
        if (!isset($data[$field]) || $data[$field] === null || $data[$field] === '') {
            $data[$field] = 0;
        }
    }

    $evaluation->update($data);

    return back()->with('success', 'تم تحديث التقييم بنجاح');
}

    public function destroy($id)
    {
        $evaluation = Evaluation::where('teacher_id', auth()->id())->findOrFail($id);
        $evaluation->delete();

        return back()->with('success', 'تم حذف التقييم');
    }

    /**
     * قواعد التحقق المشتركة
     */
protected function validatedData(Request $request): array
{
    $rules = [
        'student_id'   => ['required','exists:users,id'],
        'type'         => ['required','in:tajweed,memorization,revision,attendance'],
        'date'         => ['required','date'],

        // إجباري فقط عندما يكون هذا النوع هو المختار
        'tajweed'      => ['nullable','numeric','min:0','max:100','required_if:type,tajweed'],
        'memorization' => ['nullable','numeric','min:0','max:100','required_if:type,memorization'],
        'revision'     => ['nullable','numeric','min:0','max:100','required_if:type,revision'],
        'attendance'   => ['nullable','in:0,1','required_if:type,attendance'],

        'notes'        => ['nullable','string','max:1000'],
    ];

    $data = $request->validate($rules);

    // نضع 0 فقط للحقول غير المختارة
    $type = $data['type'];
    $fields = ['tajweed','memorization','revision','attendance'];
    foreach ($fields as $f) {
        if (!array_key_exists($f, $data) || $data[$f] === null || $data[$f] === '') {
            // إن لم يكن هذا هو النوع المختار، اجعله 0
            if ($type !== $f) $data[$f] = 0;
        }
    }

    return $data;
}
}

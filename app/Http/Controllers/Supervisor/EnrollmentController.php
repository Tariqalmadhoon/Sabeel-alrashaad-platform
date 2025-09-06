<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Center;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user   = Auth::user();
        $center = $user->center;

        // إن لم يكن للمشرف مركز مرفق، أعرض قائمة فارغة
        if (!$center) {
            return view('supervisor.enrollments.index', ['enrollments' => collect()]);
        }

        // IDs كل المجموعات التابعة للمركز
        $groupIds = $center->groups()->pluck('id');

        if ($groupIds->isEmpty()) {
            return view('supervisor.enrollments.index', ['enrollments' => collect()]);
        }

        // اجلب التسجيلات مع علاقاتها
        $enrollments = Enrollment::with(['student','group'])
            ->whereIn('group_id', $groupIds)
            ->latest()
            ->paginate(20); // أو ->get()

        return view('supervisor.enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $center = Auth::user()->center;
        $groups = $center ? $center->groups()->get() : collect();

        // لا داعي لجلب كل المراكز/المجموعات الأخرى للمشرف
        return view('supervisor.enrollments.create', compact('groups'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $center = Auth::user()->center;

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'gender'          => 'required|in:male,female',
            // نتأكد أن المجموعة المختارة تتبع لنفس مركز المشرف
            'group_id'        => [
                'required',
                Rule::exists('groups', 'id')->when($center, function ($rule) use ($center) {
                    $rule->where('center_id', $center->id);
                }),
            ],
            'enrollment_date' => 'required|date',
            'status'          => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'birth_date'      => 'required|date',
            'address'         => 'required|string|max:255',
        ]);

        $student = User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make('123456789'),
            'role'       => 'student',
            'gender'     => $validated['gender'],
            'phone'      => $validated['phone'],
            'birth_date' => $validated['birth_date'],
            'address'    => $validated['address'],
        ]);

        Enrollment::create([
            'student_id'      => $student->id,
            'group_id'        => $validated['group_id'],
            'enrollment_date' => $validated['enrollment_date'],
            'status'          => $validated['status'],
        ]);

        return redirect()
            ->route('supervisor.enrollments.index')
            ->with('success', 'تم تسجيل الطالب بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('supervisor.enrollments.edit');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment)
    {
        return view('supervisor.enrollments.edit', compact('enrollment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $enrollment->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('supervisor.enrollments.index')
            ->with('success', 'تم تحديث الحالة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment) // استخدام Model Binding أنظف
    {
        $enrollment->delete();
        return redirect()->route('supervisor.enrollments.index');
    }
}

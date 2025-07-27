<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Center;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;


class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enrollments = Enrollment::all();
        return view('supervisor.enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = Group::all();
        $enrollments = Group::all();
        $centers = Center::all();
        return view('supervisor.enrollments.create', compact('groups', 'enrollments', 'centers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'gender' => 'required|in:male,female',
            'group_id' => 'required|exists:groups,id',
            'enrollment_date' => 'required|date',
            'status' => 'required|string',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:255',
        ]);


        $student = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Hash::make('123456789'),
            'role' => 'student',
            'gender' => $validated['gender'],
            'phone' => $validated['phone'],
            'birth_date' => $validated['birth_date'],
            'address' => $validated['address'],
        ]);

        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'group_id' => $validated['group_id'],
            'enrollment_date' => $validated['enrollment_date'],
            'status' => $validated['status']
        ]);


        return redirect()->route('supervisor.enrollments.index')->with('success', 'تم تسجيل الطالب بنجاح');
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
        $students = User::where('role', 'student')->get();
        $groups = Group::all();
        return view('supervisor.enrollments.edit', compact('enrollment', 'students', 'groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request , Enrollment $enrollment)
    {
             $request->validate([
            'student_id' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
            'enrollment_date' => 'required|date',
            'status' => 'required|string',
        ]);

        $enrollment->update($request->all());
        return redirect()->route('supervisor.enrollments.index')->with('success', 'تم التعديل بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enrollments=Enrollment::findOrFail($id);
        $enrollments->delete();
        return redirect()->route('supervisor.enrollments.index');
    }
}

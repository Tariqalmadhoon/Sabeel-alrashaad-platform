<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;

use App\Models\Group;


class AttendanceController extends Controller
{
    public function index()
{
    $attendances = Attendance::with('student', 'group')->latest()->get();
    return view('admin.attendances.index', compact('attendances'));
}

public function create()
{
    $students = User::where('role', 'student')->get();
    $groups = Group::all();
    return view('admin.attendances.create', compact('students', 'groups'));
}

public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:users,id',
        'group_id' => 'required|exists:groups,id',
        'date' => 'required|date',
        'status' => 'required|in:present,absent,excused',
    ]);

    Attendance::create([
        'student_id' => $request->student_id,
        'group_id' => $request->group_id,
        'date' => $request->date,
        'status' => $request->status,
        'notes' => $request->notes,
    ]);

    return redirect()->route('admin.attendances.index')->with('success', 'تم حفظ الحضور بنجاح');
}


public function edit(Attendance $attendance)
{
    $students = User::where('role', 'student')->get();
    $groups = Group::all();
    return view('admin.attendances.edit', compact('attendance', 'students', 'groups'));
}


public function update(Request $request, Attendance $attendance)
{
    $request->validate([
        'student_id' => 'required|exists:users,id',
        'group_id' => 'required|exists:groups,id',
        'date' => 'required|date',
        'status' => 'required|in:present,absent,excused',
    ]);

    $attendance->update([
        'student_id' => $request->student_id,
        'group_id' => $request->group_id,
        'date' => $request->date,
        'status' => $request->status,
        'notes' => $request->notes,
    ]);

    return redirect()->route('admin.attendances.index')->with('success', 'تم تحديث الحضور بنجاح');
}



public function destroy($id){
$attendances = Attendance::findOrFail($id);
$attendances->delete();
return redirect()->route('admin.attendances.index')->with('success' , 'تم حذف الطالب بنجاح ');
}

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Center;
use App\Models\Enrollment;
use App\Models\User;

use App\Models\Group;


class AttendanceController extends Controller
{
    public function index()
    {
        $centers = Center::with('groups')->get();

        return view('admin.attendances.index', compact('centers'));
    }

    public function create()
    {
        $students = User::where('role', 'student')->get();
        $groups = Group::all();
        return view('admin.attendances.create', compact('students', 'groups'));
    }

    public function store(Request $request)
    {
        try {
            foreach ($request->attendences as $studentid => $attendence) {

                if ($attendence ==='present') {
                    $attendence_status ='present';
                } else if ($attendence ==='absent') {
                    $attendence_status ='absent';
                } else if ($attendence ==='excused') {
                    $attendence_status ='excused';
                }

                Attendance::create([
                    'student_id' => $studentid,
                    'group_id' => $request->group_id,
                    'date' => date('Y-m-d'),
                    'status' => $attendence_status,


                ]);
            }

            return redirect()->back()->with('success', 'تم تسجيل الحضور بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function show($id)
    {
        $students = Enrollment::where('group_id', $id)->get();


        return view('admin.attendances.show', compact('students'));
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



    public function destroy($id)
    {
        $attendances = Attendance::findOrFail($id);
        $attendances->delete();
        return redirect()->route('admin.attendances.index')->with('success', 'تم حذف الطالب بنجاح ');
    }
}

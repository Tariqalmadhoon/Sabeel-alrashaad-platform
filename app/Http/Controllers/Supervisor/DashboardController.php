<?php

namespace App\Http\Controllers\Supervisor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $supervisor = Auth::user();
        $center     = $supervisor->center;
        $teachersCount = 0;
        $supervisorId = $supervisor->id;

        $studentsCount = Enrollment::query()
            ->whereRelation('group.center', 'supervisor_id', $supervisorId)
            ->distinct('student_id')
            ->count('student_id');
        //-----------------------------------
        // عدد المعلمين في المركز
        $teachersCount = Group::where('center_id', $center->id)
            ->whereNotNull('teacher_id')
            ->distinct('teacher_id')
            ->count('teacher_id');
        //-----------------------------------
        $month = now()->month;
        $year  = now()->year;

        // نسبة الحضور هذا الشهر
        $monthlyTotalAttendance = Attendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();
        $monthlyPresent = Attendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->whereRelation('group.center', 'supervisor_id', $supervisorId)
            ->where('status', 'present')
            ->count();
        $monthlyAbsent = Attendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->whereRelation('group.center', 'supervisor_id', $supervisorId)
            ->where('status', 'absent')
            ->count();
        //نسبة الحضور
        $monthlyAttendanceRatePresent = $monthlyTotalAttendance > 0
            ? round(($monthlyPresent / $monthlyTotalAttendance) * 100, 2)
            : 0;
        //نسبة الغياب
        $monthlyAttendanceRateAbsent = $monthlyTotalAttendance > 0
            ? round(($monthlyAbsent / $monthlyTotalAttendance) * 100, 2)
            : 0;





        return view('supervisor.index', compact(
            'supervisor',
            'teachersCount',
            'studentsCount',
            'monthlyAttendanceRatePresent',
            'monthlyAttendanceRateAbsent',
        ));
    }
}

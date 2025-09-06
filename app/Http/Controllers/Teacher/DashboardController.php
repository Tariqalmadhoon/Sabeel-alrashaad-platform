<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\Group;
use App\Models\Revision;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Conversation;
use App\Models\Memorization;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
   public function index()
{

      $convs = Conversation::forUser(auth()->id())
        ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
        ->latest()
        ->get();
    $teacher = Auth::user();

    $teacherId = auth()->id();

    // جلب المجموعات التي يدرسها المعلم
    $groupIds = Group::where('teacher_id', $teacherId)->pluck('id');

    // جلب عدد الطلاب الموجودين في هذه المجموعات
    $studentCount = Enrollment::whereIn('group_id', $groupIds)
                              ->distinct('student_id')
                              ->count('student_id');

    // باقي الإحصائيات
    $groupCount = $groupIds->count();
    $memorizationCount = Memorization::where('teacher_id', $teacherId)->count();
    $revisionCount = Revision::where('teacher_id', $teacherId)->count();
    $attendanceCount = Attendance::whereIn('group_id', $groupIds)->count();

    return view('teacher.dashboard', compact(
        'groupCount', 'studentCount', 'memorizationCount',
        'revisionCount', 'attendanceCount' , 'teacher' ,'convs'
    ));
}
}

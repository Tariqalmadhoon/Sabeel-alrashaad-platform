<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RemoteSession;

class RemoteSessionController extends Controller
{
  public function index(Request $request)
    {
        $student = auth()->user();

        // معلّمو الطالب من خلال المجموعات المُسجّل فيها
        // groupsAsStudent: علاقة ManyToMany عندك (موجودة في User)
        $teacherIds = $student->groupsAsStudent()->pluck('teacher_id')->filter()->unique()->values();

        // فلاتر اختيارية
        $q = RemoteSession::with('teacher')
            ->whereIn('teacher_id', $teacherIds);

        if ($request->filled('from')) {
            $q->where('start_time', '>=', $request->from.' 00:00:00');
        }
        if ($request->filled('to')) {
            $q->where('start_time', '<=', $request->to.' 23:59:59');
        }
        if ($request->filled('teacher_id')) {
            $q->where('teacher_id', $request->teacher_id);
        }

        $sessions = $q->orderByDesc('start_time')->paginate(12);

        // لأزرار الفلاتر
        $teachers = $student->groupsAsStudent()
            ->with('teacher')
            ->get()
            ->pluck('teacher')
            ->filter()
            ->unique('id')
            ->values();

        return view('student.sessions.index', compact('sessions','teachers'));
    }
}

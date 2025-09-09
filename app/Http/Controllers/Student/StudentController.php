<?php

namespace App\Http\Controllers\Student;

use App\Models\Conversation;
use App\Models\Memorization;
use App\Models\RemoteSession;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
public function dashboard()
{
    $student = Auth::user();


    $drills = \App\Models\Drill::visibleFor($student)->latest()->paginate(1);


    $memorization = Memorization::where('student_id', $student->id)
        ->latest('created_at')->first();

    $convs = Conversation::forUser($student->id)
        ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
        ->latest()->get();

    // حمّل مجموعات الطالب مع المركز والمعلّم
    $student->load([
        'groupsAsStudent:id,name,center_id,teacher_id',
        'groupsAsStudent.center:id,name',
        'groupsAsStudent.teacher:id,name'
    ]);

    // استخرج IDs المعلّمين من مجموعات الطالب
    $teacherIds = $student->groupsAsStudent
        ->pluck('teacher_id')
        ->filter()
        ->unique()
        ->values();

    // إن كان للطالب أكثر من معلّم عبر مجموعات مختلفة، نجيب جلسات الكل
    $sessions = \App\Models\RemoteSession::query()
        ->with('teacher:id,name')              // لعرض اسم المعلّم
        ->whereIn('teacher_id', $teacherIds)
        // ->where('start_time', '>=', now())   // إن أردت القادمة فقط
        ->orderBy('start_time', 'asc')
        ->get(['id','title','join_url','start_time','teacher_id']);

    /* --- كود التقدّم بدون juz_number كما هو عندك --- */
    $totalQuranVerses = 6236;
    $totalJuz         = 30;
    $rows = \App\Models\Memorization::query()
        ->where('student_id', $student->id)
        ->get(['surah','from_verse','to_verse','created_at']);

    $bySurah = [];
    foreach ($rows as $r) {
        $s = trim((string)$r->surah);
        $a = (int) $r->from_verse;
        $b = (int) $r->to_verse;
        if ($a <= 0 || $b <= 0) continue;
        if ($a > $b) [$a, $b] = [$b, $a];
        $bySurah[$s][] = [$a, $b];
    }
    $merge = function(array $intervals) {
        if (empty($intervals)) return [];
        usort($intervals, fn($x,$y) => $x[0] <=> $y[0]);
        $merged = [];
        [$curS, $curE] = $intervals[0];
        for ($i=1; $i<count($intervals); $i++){
            [$s,$e] = $intervals[$i];
            if ($s <= $curE + 1) $curE = max($curE, $e);
            else { $merged[] = [$curS, $curE]; [$curS, $curE] = [$s, $e]; }
        }
        $merged[] = [$curS, $curE];
        return $merged;
    };
    $uniqueVerses = 0;
    foreach ($bySurah as $intervals) {
        foreach ($merge($intervals) as [$s,$e]) $uniqueVerses += ($e - $s + 1);
    }
    $versesPerJuzAvg = $totalQuranVerses / $totalJuz;
    $completedJuzEst = (int) floor($uniqueVerses / $versesPerJuzAvg);
    $completedJuz    = min($completedJuzEst, $totalJuz);
    $remainingJuz    = max($totalJuz - $completedJuz, 0);
    $pct             = $totalQuranVerses > 0 ? round(($uniqueVerses / $totalQuranVerses) * 100) : 0;

    $last = $memorization;
    $lastSurah = $last->surah ?? null;
    $lastAyah  = $last->to_verse ?? null;
    $lastAt    = optional($last)->created_at;

    $progress = [
        'totalJuz'       => $totalJuz,
        'completed'      => $completedJuz,
        'remaining'      => $remainingJuz,
        'pct'            => $pct,
        'uniqueVerses'   => $uniqueVerses,
        'lastSurah'      => $lastSurah,
        'lastAyah'       => $lastAyah,
        'lastAt'         => $lastAt,
        'isEstimatedJuz' => true,
    ];

    // مراكز ومجموعات للعرض (من مجموعات الطالب)
    $centers = $student->groupsAsStudent->pluck('center.name')->filter()->unique();
    $groups  = $student->groupsAsStudent;

    return view('student.dashboard', compact(
        'student','memorization','convs','sessions','progress','centers','groups' ,'drills'
    ));
}


public function progress()
{
    return view('student.progress');
}

}

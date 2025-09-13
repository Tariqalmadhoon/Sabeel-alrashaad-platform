<?php

 namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Drill;
use App\Models\StudentDrillAttempt;
use App\Models\StudentDrillItem;
use Illuminate\Http\Request;

class DrillAttemptController extends Controller
{
    public function index(Drill $drill){
        $attempts = StudentDrillAttempt::with('student')
            ->where('drill_id',$drill->id)->latest()->paginate(20);
        return view('teacher.drills.attempts.index', compact('drill','attempts'));
    }

    public function show(StudentDrillAttempt $attempt){
        $attempt->load(['items.drillItem','student','drill']);
        return view('teacher.drills.attempts.show', compact('attempt'));
    }

    public function grade(Request $r, StudentDrillAttempt $attempt){
        $updates = $r->input('items', []); // [student_drill_item_id => ['score'=>1,'teacher_notes'=>'...']]
        foreach($updates as $itemId=>$data){
            $item = StudentDrillItem::where('attempt_id',$attempt->id)->findOrFail($itemId);
            $item->update([
                'score'=> min((int)($data['score'] ?? 0), $item->score_max),
                'teacher_notes'=> $data['teacher_notes'] ?? null,
                'review_status'=>'reviewed'
            ]);
        }
        $attempt->update([
            'score_raw'=> $attempt->items()->sum('score'),
            'score_max'=> $attempt->items()->sum('score_max'),
            'status'   => 'graded'
        ]);
        return back()->with('ok','تم حفظ التقييم.');
    }
}

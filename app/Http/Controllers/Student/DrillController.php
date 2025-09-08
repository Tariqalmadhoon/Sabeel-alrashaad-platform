<?php

 namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Drill;
use App\Models\DrillItem;
use App\Models\StudentDrillAttempt;
use App\Models\StudentDrillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DrillController extends Controller
{
    public function index(){
    $student = auth()->user();
    $drills = \App\Models\Drill::visibleFor($student)->latest()->paginate(12);
    return view('student.drills.index', compact('drills'));
}

public function start(\App\Models\Drill $drill){
    // أمان: الطالب لازم يكون ضمن نفس المجموعة
    $allowed = auth()->user()->groupsAsStudent()->where('groups.id', $drill->group_id)->exists();
    abort_unless($allowed, 403);

    $items = $drill->items;
    return view('student.drills.start', compact('drill','items'));
}


    public function submit(Request $r, Drill $drill){
        $startAt = now()->parse($r->started_at ?? now());
        $duration = now()->diffInSeconds($startAt);

        $attempt = StudentDrillAttempt::create([
            'drill_id'=>$drill->id,
            'student_id'=>auth()->id(),
            'duration_seconds'=>$duration,
            'status'=>'submitted',
        ]);

        $scoreRaw = 0; $scoreMax = 0;
        $answers = $r->input('answers', []);

        foreach($drill->items as $item){
            $payload = $answers[$item->id] ?? [];
            $score=0; $max=1; $review='auto';

            if(in_array($item->item_type, ['minimal_pair','rule_quiz'])){
                $selected = isset($payload['selected_index']) ? (int)$payload['selected_index'] : null;
                $correct  = $item->content['answer_index'] ?? null;
                $score = (int)($selected !== null && $selected === (int)$correct);
                $max   = 1;
                $review= 'auto';
            } else { // repeat_after (رفع ملف صوت)
                // ملف داخل name="answers[ITEM_ID][audio_file]"
                if($r->hasFile("answers.{$item->id}.audio_file")){
                    $file = $r->file("answers.{$item->id}.audio_file");
                    $path = $file->store('recitations','public');
                    $payload['audio_path'] = '/storage/'.$path;
                    $payload['length'] = $payload['length'] ?? null; // ممكن تحسبه لاحقاً بـ ffmpeg
                }
                $score=0; $max=1; $review='pending_review';
            }

            StudentDrillItem::create([
                'attempt_id'=>$attempt->id,
                'drill_item_id'=>$item->id,
                'answer_payload'=>$payload,
                'score'=>$score,
                'score_max'=>$max,
                'review_status'=>$review
            ]);

            $scoreRaw += $score; $scoreMax += $max;
        }

        $attempt->update([
            'score_raw'=>$scoreRaw,
            'score_max'=>$scoreMax,
            'status'=> $attempt->items()->where('review_status','pending_review')->exists() ? 'in_review' : 'graded'
        ]);

        return redirect()->route('student.drills.index')
            ->with('ok','تم حفظ محاولتك '.($attempt->status==='in_review'?'(بعض البنود تنتظر تقييم المعلم)':''));
    }

    // اختياري: سجل المحاولات وتفاصيل محاولة
    public function history(){
        $attempts = StudentDrillAttempt::with('drill')->where('student_id',auth()->id())->latest()->paginate(15);
        return view('student.drills.history', compact('attempts'));
    }
    public function showAttempt(StudentDrillAttempt $attempt){
        abort_unless($attempt->student_id === auth()->id(), 403);
        $attempt->load(['items.drillItem','drill']);
        return view('student.drills.attempt', compact('attempt'));
    }
}

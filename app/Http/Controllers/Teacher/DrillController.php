<?php

 namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Drill;
use App\Models\DrillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use Illuminate\Support\Facades\DB;
use App\Events\DrillCreatedBroadcast;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DrillCreatedNotification;



class DrillController extends Controller
{
    public function index(){
        $drills = Drill::withCount('items')->where('created_by', auth()->id())->latest()->paginate(12);
        return view('teacher.drills.index', compact('drills'));
    }

    public function create(){
        return view('teacher.drills.create');
    }

   public function store(Request $r){
    $r->validate([
        'title'=>'required|string|max:255',
        'type'=>'required|in:minimal_pair,rule_quiz,repeat_after,mixed',
        'duration_seconds'=>'nullable|integer|min:30|max:900',
        'items'=>'required|array|min:1',
        'items.*.item_type'=>'required|in:minimal_pair,rule_quiz,repeat_after',
    ]);

    // المعلم يمتلك مجموعة واحدة
    $groupId = auth()->user()->groupsAsTeacher()->value('id');
    if(!$groupId){
        return back()->withInput()->withErrors(['group'=>'لا توجد مجموعة مرتبطة بهذا المعلم.']);
    }

    $drill = \App\Models\Drill::create([
        'title'            => $r->title,
        'skill_tag'        => $r->skill_tag,
        'type'             => $r->type,
        'duration_seconds' => $r->duration_seconds ?? 120,
        'visibility'       => null,
        'created_by'       => auth()->id(),
        'group_id'         => $groupId, // ← ربط تلقائي
    ]);

    // … أكمل إنشاء العناصر كما كنت (DrillItem::create لكل عنصر)
    foreach(($r->items ?? []) as $i=>$item){
        $content = [];
        if($item['item_type']==='minimal_pair'){
            $content = [
              'prompt'=> $item['prompt'] ?? 'اختر الإجابة الصحيحة',
              'options'=> array_values(array_filter($item['options'] ?? [])),
              'answer_index'=> (int)($item['answer_index'] ?? 0),
            ];
        } elseif($item['item_type']==='rule_quiz'){
            $content = [
              'question'=> $item['question'] ?? 'سؤال',
              'choices'=> array_values(array_filter($item['choices'] ?? [])),
              'answer_index'=> (int)($item['answer_index'] ?? 0),
              'explain'=> $item['explain'] ?? '',
            ];
        } else { // repeat_after
            $audioUrl = $item['audio_url'] ?? null;
            if(isset($item['audio_file']) && $item['audio_file'] instanceof \Illuminate\Http\UploadedFile){
                $path = $item['audio_file']->store('drills','public');
                $audioUrl = '/storage/'.$path;
            }
            $content = [
              'audio_url'=> $audioUrl,
              'max_seconds'=> (int)($item['max_seconds'] ?? 15),
              'hint'=> $item['hint'] ?? '',
            ];
        }

        \App\Models\DrillItem::create([
            'drill_id'=> $drill->id,
            'order'   => $i+1,
            'item_type'=> $item['item_type'],
            'content' => $content,
        ]);
    }



    return redirect()->route('teacher.drills.index')->with('ok','تم إنشاء التمرين.');
}

}

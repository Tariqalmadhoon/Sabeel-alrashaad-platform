<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{ChannelRequest, ChannelRequestItem, Conversation, Group, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChannelRequestController extends Controller
{
    public function create()
    {
        $teacher = Auth::user();
        $groups = $teacher->groupsAsTeacher()->with('students:id,name')->get(['id','name','teacher_id']);
        // قنوات موجودة (اختياري للدمج)
        $teacherGroupIds = $groups->pluck('id');
        $conversations = Conversation::query()
            ->whereIn('id', function($q) use ($teacherGroupIds) {
                // إن كانت عندك طريقة لتحديد قنوات المجموعات، اتركه فارغًا أو اجلب كل القنوات
                $q->select('id')->from('conversations');
            })->get(['id','title']);

        return view('teacher.channel_requests.create', compact('groups','conversations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:create_group_channel,merge_into_channel',
            'group_id' => 'nullable|exists:groups,id',
            'conversation_id' => 'nullable|exists:conversations,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:users,id'
        ]);

        $teacher = Auth::user();

        if ($request->type === 'create_group_channel') {
            // تأكد أن المجموعة فعلاً للمعلم
            Group::where('id',$request->group_id)->where('teacher_id',$teacher->id)->firstOrFail();
        }

        DB::transaction(function() use ($request, $teacher) {
            $channelRequest = ChannelRequest::create([
                'teacher_id'     => $teacher->id,
                'group_id'       => $request->group_id,
                'conversation_id'=> $request->conversation_id,
                'type'           => $request->type,
                'status'         => 'pending',
                'note'           => $request->note,
            ]);

            $items = collect($request->student_ids)->unique()->map(fn($sid)=>[
                'channel_request_id' => $channelRequest->id,
                'student_id' => $sid,
                'status' => 'pending',
                'created_at'=>now(),'updated_at'=>now(),
            ])->toArray();

            DB::table('channel_request_items')->insert($items);
        });

        return redirect()->route('teacher.channel_requests.create')
            ->with('ok','تم إرسال الطلب للأدمن لاعتماده.');
    }
}

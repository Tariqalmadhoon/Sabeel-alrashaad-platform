<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ChannelRequest, Conversation, Group};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChannelRequestApprovalController extends Controller
{
    public function index()
    {
        $requests = ChannelRequest::with(['teacher:id,name','group:id,name','conversation:id,title'])
            ->latest()->paginate(20);
        return view('admin.channel_requests.index', compact('requests'));
    }

    public function show(ChannelRequest $request)
    {
        $request->load(['teacher:id,name','group:id,name,teacher_id','conversation:id,title','items.student:id,name']);
        return view('admin.channel_requests.show', ['req'=>$request]);
    }

    public function approve(ChannelRequest $request, Request $http)
    {
        $http->validate(['note'=>'nullable|string']);

        DB::transaction(function() use ($request, $http) {
            $request->update(['status'=>'approved','admin_decision_note'=>$http->note]);

            // 1) حدد القناة الهدف (أنشئ واحدة لو النوع = إنشاء قناة مجموعة)
            $conv = $request->conversation;
            if ($request->type === 'create_group_channel') {
                $group = $request->group()->firstOrFail();
                $conv = Conversation::create(['title' => 'مجموعة '.$group->name]);
            }

            if (!$conv) return; // لا قناة هدف

            // 2) أضف المعلم
            $conv->users()->syncWithoutDetaching([$request->teacher_id => ['created_at'=>now(),'updated_at'=>now()]]);

            // 3) أضف الطلاب
            $studentIds = $request->items()->where('status','pending')->pluck('student_id');
            if ($studentIds->isNotEmpty()) {
                $conv->users()->syncWithoutDetaching(
                    $studentIds->mapWithKeys(fn($id)=>[$id=>['created_at'=>now(),'updated_at'=>now()]])->toArray()
                );
                $request->items()->whereIn('student_id',$studentIds)->update(['status'=>'approved']);
            }
        });

        return back()->with('ok','تم اعتماد الطلب وتنفيذه.');
    }

    public function reject(ChannelRequest $request, Request $http)
    {
        $http->validate(['note'=>'nullable|string']);
        $request->update(['status'=>'rejected','admin_decision_note'=>$http->note]);
        $request->items()->where('status','pending')->update(['status'=>'rejected','reason'=>'رفض من الأدمن']);
        return back()->with('ok','تم رفض الطلب.');
    }
}

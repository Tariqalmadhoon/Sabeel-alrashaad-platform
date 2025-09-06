<?php

namespace App\Events;


use App\Models\Message;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public function __construct(public Message $message){ $this->message->load('user:id,name'); }

    public function broadcastOn(){ return new PrivateChannel('conversation.'.$this->message->conversation_id); }

    // إن ما بدك تكتب الاسم الكامل في JS، فعّل هذا:
    public function broadcastAs(){ return 'message.sent'; }

    public function broadcastWith(){
        return [
            'id'=>$this->message->id,
            'body'=>$this->message->body,
            'user'=>['id'=>$this->message->user->id,'name'=>$this->message->user->name],
            'created_at'=>$this->message->created_at->toISOString(),
        ];
    }
}

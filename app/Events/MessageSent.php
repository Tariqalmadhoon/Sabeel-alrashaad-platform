<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;

class MessageSent implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // أرسِل بعد تأكيد المعاملة (اختياري لكنه آمن)
    public bool $afterCommit = true;

    // حدّد قناة/طابور لو أردت فصل بثّ الإشعارات
    public string $connection = 'database';   // أو 'redis' إن كنت تستخدم Redis
    public string $queue = 'broadcasts';

    // محاولات وإستراتيجيات التراجع التدريجي
    public int $tries = 5;
    public function backoff(): array { return [2, 10, 30, 60]; }

    public function __construct(public Message $message)
    {
        $this->message->load('user:id,name');
    }

    public function broadcastOn()
    {
        return new PrivateChannel('conversation.' . $this->message->conversation_id);
    }

    public function broadcastAs() { return 'message.sent'; }

    public function broadcastWith(): array
    {
        return [
            'id'         => $this->message->id,
            'body'       => $this->message->body,
            'user'       => [
                'id'   => $this->message->user->id,
                'name' => $this->message->user->name,
            ],
            'created_at' => $this->message->created_at->toIso8601String(),
        ];
    }
}

<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcastNow
{
    use SerializesModels;

    public array $payload;
    protected int $receiverId;

    public function __construct(array $payload, int $receiverId)
    {
        $this->payload    = $payload;
        $this->receiverId = $receiverId;
    }

    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    public function broadcastOn()
    {
        // قناة خاصة بالمستخدم
        return new PrivateChannel('user.' . $this->receiverId);
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}

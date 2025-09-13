<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class UserNotificationPushed implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(public Notification $notification) {}

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->notification->user_id);
    }

    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    public function broadcastWith(): array
    {
        return [
            'id'        => $this->notification->id,
            'title'     => $this->notification->title,
            'message'   => $this->notification->message,
            'type'      => $this->notification->type,
            'read'      => (bool) $this->notification->read,
            'created_at'=> optional($this->notification->created_at)->toDateTimeString(),
        ];
    }
}

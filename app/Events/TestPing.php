<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TestPing implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public int $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('App.Models.User.'.$this->userId);
    }

    public function broadcastWith()
    {
        return [
            'ok' => true,
            'ts' => now()->toISOString(),
        ];
    }
}

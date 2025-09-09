<?php



namespace App\Events;

use App\Models\Drill;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // فوري
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DrillCreatedBroadcast implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public Drill $drill, public int $conversationId) {}

    public function broadcastOn()
    {
        // نفس ما اشتركت به في الواجهة: conversation.{id}
        return new PrivateChannel('conversation.' . $this->conversationId);
    }

    // اسم الحدث الذي تسمع له الواجهة: .DrillCreated
    public function broadcastAs()
    {
        return 'DrillCreated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'       => $this->drill->id,
            'title'    => $this->drill->title,
            'duration' => $this->drill->duration_seconds,
            'type'     => $this->drill->type,
            'group_id' => $this->drill->group_id,
            'url'      => route('student.drills.index', [], false),
        ];
    }
}

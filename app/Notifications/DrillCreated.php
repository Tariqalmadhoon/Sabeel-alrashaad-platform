<?php

namespace App\Notifications;

use App\Models\Drill;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // اختياري لو عندك كيو
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DrillCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Drill $drill) {}

    // هنرسلها كـ database + broadcast (Pusher)
    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'      => 'drill_created',
            'drill_id'  => $this->drill->id,
            'title'     => $this->drill->title,
            'message'   => 'تم إضافة تمرين جديد لمجموعتك.',
            'group_id'  => $this->drill->group_id,
            'created_by'=> $this->drill->creator?->name,
            'url'       => route('student.drills.index'), // غيّرها لو بدك تفتح صفحة معينة
        ];
    }

    // محتوى البث الفوري (Pusher)
    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}

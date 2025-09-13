<?php

namespace App\Notifications;

use App\Models\Memorization;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class MemorizationRecorded extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Memorization $memorization,
        public User $teacher
    ) {}

    public function via($notifiable): array
    {
        // نخزّن في الداتابيس + نذيع عبر البثّ (Pusher)
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'تم اعتماد جلسة الحفظ',
            'message' => "المعلّم {$this->teacher->name} اعتمد لك جلسة حفظ في سورة {$this->memorization->surah} من آية {$this->memorization->from_verse} إلى {$this->memorization->to_verse}.",
            'memorization_id' => $this->memorization->id,
            // غيّر المسار حسب عرض الطالب عندك
            'link' => route('student.memorization.show', $this->memorization->id),
        ];
    }

    // اختيارية؛ لو حبيت تتحكم برسالة البث
    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}

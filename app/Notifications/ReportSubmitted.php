<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportSubmitted extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via($notifiable) { return ['database']; }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'تقرير جديد',
            'message' => 'تم إرسال تقرير جديد للمراجعة: '.$this->report->title,
            'report_id' => $this->report->id,
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportReviewed extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via($notifiable) { return ['database']; }

    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->report->status === 'approved' ? 'اعتماد تقرير' : 'رفض تقرير',
            'message' => 'تم '.$this->report->status.' تقريرك: '.$this->report->title,
            'report_id' => $this->report->id,
            'notes' => $this->report->review_notes,
        ];
    }
}

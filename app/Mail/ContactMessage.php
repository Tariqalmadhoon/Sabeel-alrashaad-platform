<?php

// app/Mail/ContactMessage.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
// (اختياري للـ Queue) use Illuminate\Contracts\Queue\ShouldQueue;

class ContactMessage extends Mailable // implements ShouldQueue
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data) { $this->data = $data; }

    public function build()
    {
        return $this->subject('رسالة تواصل جديدة من الموقع')
            ->markdown('emails.contact.message');
    }
}

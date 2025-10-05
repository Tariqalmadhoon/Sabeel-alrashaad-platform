<?php

 namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(ContactRequest $request)
    {
        // سبام بسيط: لو الحقل الخفي ممتلئ نرجع نجاح صامت
        if ($request->filled('website')) {
            return back()->with('success', 'تم استلام رسالتك.');
        }

        $data = $request->only(['name','email','phone','message']);

        // الإيميل المستلم من .env أو config/mail.php
        $to = config('mail.contact_to', env('CONTACT_TO_EMAIL'));

        // للإرسال الفوري:
        Mail::to($to)->send(new ContactMessage($data));
        // ولو بدك Queue: استبدل بـ ->queue(..) وفعّل العامل

        return back()->with('success', 'تم إرسال رسالتك بنجاح، شكرًا لتواصلك معنا.');
    }
}

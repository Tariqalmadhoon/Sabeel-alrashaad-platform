<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'    => ['required','string','max:100'],
            'email'   => ['required','email','max:150'],
            'phone'   => ['required','string','max:30'],
            'message' => ['required','string','min:10','max:2000'],
            'website' => ['nullable','size:0'], // honeypot ضد السبام
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الجوال',
            'message' => 'نص الرسالة',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChannelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
     public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'         => ['nullable','string','max:255'],
            // غالباً لا نسمح بتغيير النوع بعد الإنشاء، لذلك لا نطلبه هنا
            'participants'  => ['required','array','min:1'],
            'participants.*'=> ['integer','distinct','exists:users,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $conv  = $this->route('channel'); // Conversation
            $parts = array_unique($this->input('participants', []));

            if ($conv->type === 'direct' && count($parts) !== 2) {
                $v->errors()->add('participants', 'قناة Direct يجب أن تحتوي مشاركين فقط.');
            }
        });
    }
}

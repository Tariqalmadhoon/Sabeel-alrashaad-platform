<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['nullable','string','max:255'],
            'type'         => ['required', Rule::in(['direct','group','center'])],
            'center_id'    => ['nullable','integer','exists:centers,id'],
            'group_id'     => ['nullable','integer','exists:groups,id'],
            'participants' => ['required','array','min:1'],
            'participants.*'=> ['integer','distinct','exists:users,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $type   = $this->input('type');
            $parts  = array_unique($this->input('participants', []));

            if ($type === 'direct') {
                if (count($parts) !== 2) {
                    $v->errors()->add('participants', 'قناة Direct يجب أن تحتوي مشاركين فقط.');
                }
            }

            if ($type === 'group' && !$this->filled('group_id')) {
                $v->errors()->add('group_id', 'حقل المجموعة مطلوب عند اختيار نوع Group.');
            }

            if ($type === 'center' && !$this->filled('center_id')) {
                $v->errors()->add('center_id', 'حقل المركز مطلوب عند اختيار نوع Center.');
            }
        });
    }
}

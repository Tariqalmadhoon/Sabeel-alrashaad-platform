<?php


namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class StoreConversationRequest extends FormRequest
{
public function authorize(): bool
{
return true; // أضف صلاحياتك حسب الحاجة
}


public function rules(): array
{
return [
'title' => ['required','string','max:255'],
'type' => ['required','in:direct,group,center'],
'created_by' => ['required','exists:users,id'],
'center_id' => ['nullable','exists:centers,id'],
'group_id' => ['nullable','exists:groups,id'],
'participants'=> ['required','array'],
'participants.*' => ['integer','exists:users,id'],
];
}


public function messages(): array
{
return [
'participants.required' => 'الرجاء اختيار المشاركين.',
];
}
}

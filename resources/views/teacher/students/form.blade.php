@php
  $isEdit = isset($student); // نفرّق بين create و edit
@endphp

<div class="form-group">
    <label>المجموعة</label>
    <select name="group_id" class="form-control" required>
        <option value="">-- اختر مجموعة --</option>
        @foreach($groups as $group)
            <option value="{{ $group->id }}"
                @if(old('group_id'))
                    {{ old('group_id') == $group->id ? 'selected' : '' }}
                @elseif($isEdit && optional($student->groupsAsStudent->first())->pivot?->group_id == $group->id)
                    selected
                @endif
            >{{ $group->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>الاسم</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $isEdit ? $student->name : '') }}" required>
</div>

<div class="form-group">
    <label>البريد الإلكتروني</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $isEdit ? $student->email : '') }}" required>
</div>

<div class="form-group">
    <label>كلمة المرور
        @if($isEdit) <small class="text-muted">(اتركه فارغًا إذا لا تريد تغييره)</small> @endif
    </label>
    <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}>
</div>

<div class="form-group">
    <label>تأكيد كلمة المرور</label>
    <input type="password" name="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }}>
</div>

<div class="form-group">
    <label>الجنس</label>
    <select name="gender" class="form-control">
        <option value="">-- اختر --</option>
        <option value="male"   {{ old('gender', $isEdit ? $student->gender : '') == 'male' ? 'selected' : '' }}>ذكر</option>
        <option value="female" {{ old('gender', $isEdit ? $student->gender : '') == 'female' ? 'selected' : '' }}>أنثى</option>
    </select>
</div>

<div class="form-group">
    <label>رقم الهاتف</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $isEdit ? $student->phone : '') }}">
</div>

<div class="form-group">
    <label>العنوان</label>
    <input type="text" name="address" class="form-control"
           value="{{ old('address', $isEdit ? $student->address : '') }}">
</div>

<div class="form-group">
    <label>تاريخ الميلاد</label>
    <input type="date" name="birth_date" class="form-control"
           value="{{ old('birth_date', $isEdit ? $student->birth_date : '') }}">
</div>


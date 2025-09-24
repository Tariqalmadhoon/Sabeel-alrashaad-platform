

{{-- <select name="group_id" required>
    @foreach($groups as $group)
        <option value="{{ $group->id }}">{{ $group->name }}</option>
    @endforeach
</select> --}}


@php
    $isEdit = $isEdit ?? (isset($user) && $user?->exists);
@endphp



<div class="form-group">
    <label>الاسم</label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $user->name ?? '') }}"
           required
           @disabled($isEdit) >
</div>

<div class="form-group">
    <label>البريد الإلكتروني</label>
    <input type="email"
           name="email"
           class="form-control"
           value="{{ old('email', $user->email ?? '') }}"
           required
           @disabled($isEdit) >
</div>

<div class="form-group">
    <label>كلمة المرور {{ isset($edit) ? '(اتركه فارغًا إذا لا تريد تغييره)' : '' }}</label>
    <input type="password" name="password" class="form-control" {{ isset($edit) ? '' : 'required' }}>
</div>

<div class="form-group">
    <label>الدور</label>
    <select name="role" class="form-control" required>
        <option value="teacher" {{ old('role', $user->role ?? '') == 'teacher' ? 'selected' : '' }}>معلم</option>
    </select>
</div>


<div class="form-group transition-all duration-300 ease-in-out overflow-hidden" id="centerSelectWrapper">
    <label>المركز</label>
    <select name="center_id" class="form-control">
    <option value="">-- اختر المركز --</option>
    @if(Auth::user()->center?->id)
        <option value="{{ Auth::user()->center?->id }}" selected>
            {{ Auth::user()->center?->name }}
        </option>
    @endif
</select>
</div>

<div class="form-group">
    <label>الجنس</label>
    <select name="gender" class="form-control">
        <option value="">-- اختر --</option>
        <option value="male" {{ old('gender', $user->gender ?? '') == 'male' ? 'selected' : '' }}>ذكر</option>
        <option value="female" {{ old('gender', $user->gender ?? '') == 'female' ? 'selected' : '' }}>أنثى</option>
    </select>
</div>

<div class="form-group">
    <label>رقم الهوية</label>
    <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number', $user->identity_number ?? '') }}">
</div>


<div class="form-group">
    <label>رقم الهاتف</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
</div>
<div class="form-group">
    <label>العنوان</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $user->address ?? '') }}">
</div>

<div class="form-group">
    <label>تاريخ الميلاد</label>
    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $user->birth_date ?? '') }}">
</div>

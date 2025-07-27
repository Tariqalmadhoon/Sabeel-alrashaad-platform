

{{-- <select name="group_id" required>
    @foreach($groups as $group)
        <option value="{{ $group->id }}">{{ $group->name }}</option>
    @endforeach
</select> --}}

<div class="form-group">
    <label>الاسم</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="form-group">
    <label>البريد الإلكتروني</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="form-group">
    <label>كلمة المرور {{ isset($edit) ? '(اتركه فارغًا إذا لا تريد تغييره)' : '' }}</label>
    <input type="password" name="password" class="form-control" {{ isset($edit) ? '' : 'required' }}>
</div>

<div class="form-group">
    <label>الدور</label>
    <select name="role" class="form-control" required>
        <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>مشرف</option>
        <option value="adminCent" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>مشرف مركز</option>
        <option value="teacher" {{ old('role', $user->role ?? '') == 'teacher' ? 'selected' : '' }}>معلم</option>
        <option value="student" {{ old('role', $user->role ?? '') == 'student' ? 'selected' : '' }}>طالب</option>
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

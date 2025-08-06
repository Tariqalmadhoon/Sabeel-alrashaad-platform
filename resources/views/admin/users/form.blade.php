

{{-- <select name="group_id" required>
    @foreach($groups as $group)
        <option value="{{ $group->id }}">{{ $group->name }}</option>
    @endforeach
</select> --}}


<style>
    #centerSelectWrapper {
        max-height: 500px;
        opacity: 1;
        visibility: visible;
        transition: all 0.3s ease-in-out;
    }

    #centerSelectWrapper.hidden {
        max-height: 0;
        opacity: 0;
        visibility: hidden;
        padding: 0;
        margin: 0;
    }
</style>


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
    <select name="role" id="roleSelect" class="form-control" required>
        @foreach ($roles as $key => $label)
            <option value="{{ $key }}" {{ old('role', $user->role ?? '') == $key ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group transition-all duration-300 ease-in-out overflow-hidden" id="centerSelectWrapper">
    <label>المركز</label>
    <select name="center_id" class="form-control">
        <option value="">-- اختر المركز --</option>
        @foreach($centers as $center)
            <option value="{{ $center->id }}" {{ old('center_id', $user->center_id ?? '') == $center->id ? 'selected' : '' }}>
                {{ $center->name }}
            </option>
        @endforeach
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




<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('roleSelect');
        const centerWrapper = document.getElementById('centerSelectWrapper');

        const showCenter = () => {
            centerWrapper.classList.remove('hidden');
        };

        const hideCenter = () => {
            centerWrapper.classList.add('hidden');
        };

        const toggleCenterVisibility = () => {
            const selectedRole = roleSelect.value;
            if (selectedRole === 'teacher') {
                showCenter();
            } else {
                hideCenter();
            }
        };

        // عند تغيير الدور
        roleSelect.addEventListener('change', toggleCenterVisibility);

        // وقت تحميل الصفحة (مفيد للتعديل)
        toggleCenterVisibility();
    });
</script>

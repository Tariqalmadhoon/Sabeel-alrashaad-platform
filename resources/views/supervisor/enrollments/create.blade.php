@extends('supervisor.master')
@section('title', 'تسجيل طالب جديد')

@section('content')
<h2>تسجيل طالب جديد</h2>
<form method="POST" action="{{ route('supervisor.enrollments.store') }}">
    @csrf

    <div class="form-group">
        <label>اسم الطالب</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="form-group">
    <label for="phone">رقم الهاتف</label>
    <input type="text" name="phone" class="form-control" required>
</div>

<div class="form-group">
    <label for="birth_date">تاريخ الميلاد</label>
    <input type="date" name="birth_date" class="form-control" required>
</div>

<div class="form-group">
    <label for="address">العنوان</label>
    <input type="text" name="address" class="form-control" required>
</div>

    <div class="form-group">
        <label>الجنس</label>
        <select name="gender" class="form-control" required>
            <option value="male">ذكر</option>
            <option value="female">أنثى</option>
        </select>
    </div>

    <div class="form-group transition-all duration-300 ease-in-out overflow-hidden" id="centerSelectWrapper">
    <label>المركز</label>
    <select name="center_id" class="form-control">
        <option value="">-- اختر المركز --</option>
             <option value="{{ Auth::user()->center->id }}">
                {{ Auth::user()->center->name }}
            </option>
     </select>
</div>


    <div class="form-group">
        <label>المجموعة</label>
        <select name="group_id" class="form-control" required>
            @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>تاريخ التسجيل</label>
        <input type="date" name="enrollment_date" class="form-control" required>
    </div>





    <div class="form-group">
        <label>الحالة</label>
        {{-- <input type="text" name="status" class="form-control" required> --}}
        <select name="status" class="form-control" required>
            <option value="1">active</option>
            <option value="2">inactive</option>

        </select>


    <button type="submit" class="btn btn-primary">تسجيل</button>
</form>
@endsection

@extends('admin.master')
@section('title', 'تسجيل حضور')

@section('content')
<div class="container">
    <h2>تسجيل حضور</h2>
   @php
    $students = \App\Models\User::where('role', 'student')->get();
    $groups = \App\Models\Group::all();
@endphp

<form action="{{ route('admin.attendances.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>الطالب</label>
        <select name="student_id" class="form-control" required>
            @foreach($students as $student)
                <option value="{{ $student->id }}">{{ $student->name }}</option>
            @endforeach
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
        <label>التاريخ</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="form-group">
        <label>الحالة</label>
       <select name="status" class="form-control" required>
    <option value="present">حاضر</option>
    <option value="absent">غائب</option>
    <option value="excused">معتذر</option>
</select>
    </div>

    <div class="form-group">
        <label>ملاحظات</label>
        <textarea name="notes" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">تسجيل</button>
</form>

</div>
@endsection

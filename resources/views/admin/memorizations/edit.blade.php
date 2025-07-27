@extends('admin.master')

@section('title', 'تعديل حضور')

@section('content')
<div class="container">
    <h2>تعديل سجل الحضور</h2>

    <form action="{{ route('admin.  attendances.update', $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>الطالب</label>
            <select name="student_id" class="form-control" required>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $attendance->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>المجموعة</label>
            <select name="group_id" class="form-control" required>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ $attendance->group_id == $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>التاريخ</label>
            <input type="date" name="date" class="form-control" value="{{ $attendance->date }}" required>
        </div>

        <div class="form-group">
            <label>الحالة</label>
            <select name="status" class="form-control" required>
                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>حاضر</option>
                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>غائب</option>
                <option value="excused" {{ $attendance->status == 'excused' ? 'selected' : '' }}>معتذر</option>
            </select>
        </div>

        <div class="form-group">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ $attendance->notes }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">تحديث</button>
    </form>
</div>
@endsection

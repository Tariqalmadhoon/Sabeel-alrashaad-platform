<div class="form-group">
    <label>الطالب</label>
    <select name="student_id" class="form-control" required>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ isset($enrollment) && $enrollment->student_id == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>المجموعة</label>
    <select name="group_id" class="form-control" required>
        @foreach($groups as $group)
            <option value="{{ $group->id }}" {{ isset($enrollment) && $enrollment->group_id == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>تاريخ التسجيل</label>
    <input type="date" name="enrollment_date" class="form-control" value="{{ $enrollment->enrollment_date ?? old('enrollment_date') }}" required>
</div>

<div class="form-group">
    <label>الحالة</label>
    <input type="text" name="status" class="form-control" value="{{ $enrollment->status ?? old('status') }}" required>
</div>

<button type="submit" class="btn btn-primary">حفظ</button>

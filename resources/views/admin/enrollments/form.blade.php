<div class="form-group">
    <label>الطالب</label>
    <input type="text" class="form-control" value="{{ $enrollment->student->name  }}" readonly>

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
    <select name="status" class="form-control" required>
        <option value="" disabled selected>{{ $enrollment->status }}</option>
            <option value="1">active</option>
            <option value="2">inactive</option>

        </select>
</div>

<button type="submit" class="btn btn-primary">حفظ</button>

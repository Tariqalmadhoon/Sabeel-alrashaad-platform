<!-- عرض اسم الطالب كنص ثابت -->
<div class="form-group">
    <label>الطالب</label>
    <input type="text" class="form-control" value="{{ $enrollment->student->name ?? 'غير معروف' }}" disabled>
</div>

<!-- عرض اسم المجموعة كنص ثابت -->
<div class="form-group">
    <label>المجموعة</label>
    <input type="text" class="form-control" value="{{ $enrollment->group->name ?? 'غير معروفة' }}" disabled>
</div>

<!-- تاريخ التسجيل (إظهاره فقط بدون تعديل أو إخفاؤه لو بدك) -->
<div class="form-group">
    <label>تاريخ التسجيل</label>
    <input type="date" class="form-control" value="{{ $enrollment->enrollment_date }}" disabled>
</div>

<!-- الحقل الوحيد القابل للتعديل: الحالة -->
<div class="form-group">
    <label>الحالة</label>
    <select name="status" class="form-control" required>
        <option value="active" {{ $enrollment->status == 'active' ? 'selected' : '' }}>نشط</option>
        <option value="inactive" {{ $enrollment->status == 'inactive' ? 'selected' : '' }}>غير نشط</option>
        <option value="graduated" {{ $enrollment->status == 'graduated' ? 'selected' : '' }}>متخرج</option>
    </select>
</div>


<button type="submit" class="btn btn-primary">تحديث الحالة</button>

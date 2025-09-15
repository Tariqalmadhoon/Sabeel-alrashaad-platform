@extends('admin.master')
@section('title','إضافة خبر')
@section('content')
<div class="container" dir="rtl" style="font-family: 'Tajawal', sans-serif; max-width: 900px;">
  <h4 class="mb-3"><i class="bi bi-plus-circle me-2"></i> إضافة خبر</h4>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.news.store') }}" method="post" enctype="multipart/form-data" class="card p-3 shadow-sm">
    @csrf

    <div class="mb-3">
      <label class="form-label">العنوان</label>
      <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">ملخّص (اختياري)</label>
      <input type="text" name="summary" class="form-control" value="{{ old('summary') }}">
    </div>

    <div class="mb-3">
      <label class="form-label">نص الخبر</label>
      <textarea name="body" class="form-control" rows="8" required>{{ old('body') }}</textarea>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">الظهور</label>
        <select name="visibility" class="form-select">
          <option value="public">public</option>
          <option value="teachers">teachers</option>
          <option value="students">students</option>
          <option value="admins">admins</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">تاريخ النشر</label>
        <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at') }}">
      </div>
      <div class="col-md-4 d-flex align-items-center">
        <div class="form-check me-4">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub">
          <label class="form-check-label" for="pub">نشر الآن</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="pin">
          <label class="form-check-label" for="pin">تثبيت</label>
        </div>
      </div>
    </div>

    <div class="row g-3 mt-1">
      <div class="col-md-6">
        <label class="form-label">الوسوم (مفصولة بفواصل)</label>
        <input type="text" name="tags" class="form-control" placeholder="منصة, تحديث, هام" value="{{ old('tags') }}">
      </div>
      <div class="col-md-6">
        <label class="form-label">صورة الغلاف (اختياري)</label>
        <input type="file" name="cover" class="form-control" accept="image/*">
      </div>
    </div>

    <div class="mt-3 d-flex justify-content-end gap-2">
      <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">رجوع</a>
      <button class="btn btn-success">حفظ</button>
    </div>
  </form>
</div>
@endsection

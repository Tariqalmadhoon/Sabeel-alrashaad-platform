@extends('teacher.master')
@section('title','تعديل تسميع')

@section('content')
<div class="container mt-4">

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <h4 class="mb-3">تعديل تسميع #{{ $memorization->id }}</h4>

  <form method="POST" action="{{ route('teacher.memorization.update', $memorization->id) }}">
    @csrf @method('PUT')

    <div class="row g-3">
 <div class="col-md-4">
  <label class="form-label">الطالب</label>
  <div class="form-control-plaintext fw-semibold">
    {{ $memorization->student?->name }}
  </div>
</div>

      <div class="col-md-4">
        <label class="form-label">السورة</label>
        <input type="text" name="surah" class="form-control" value="{{ old('surah',$memorization->surah) }}" required>
      </div>

      <div class="col-md-2">
        <label class="form-label">من الآية</label>
        <input type="number" name="from_verse" class="form-control" value="{{ old('from_verse',$memorization->from_verse) }}" required>
      </div>

      <div class="col-md-2">
        <label class="form-label">إلى الآية</label>
        <input type="number" name="to_verse" class="form-control" value="{{ old('to_verse',$memorization->to_verse) }}" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">الحالة</label>
        <select name="status" class="form-select" required>
          @php $st = old('status',$memorization->status); @endphp
          <option value="new"     {{ $st=='new'?'selected':'' }}>جديد</option>
          <option value="saved"   {{ $st=='saved'?'selected':'' }}>محفوظ</option>
          <option value="review"  {{ $st=='review'?'selected':'' }}>مراجعة</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">التقييم</label>
        <select name="evaluation" class="form-select" required>
          @php $ev = old('evaluation',$memorization->evaluation); @endphp
          <option value="excellent" {{ $ev=='excellent'?'selected':'' }}>ممتاز</option>
          <option value="very_good" {{ $ev=='very_good'?'selected':'' }}>جيد جدًا</option>
          <option value="good"      {{ $ev=='good'?'selected':'' }}>جيد</option>
          <option value="weak"      {{ $ev=='weak'?'selected':'' }}>ضعيف</option>
        </select>
      </div>

  <div class="col-md-3">
  <label class="form-label">تاريخ الجلسة</label>
  <div class="form-control-plaintext">
    {{ \Carbon\Carbon::parse($memorization->date)->format('Y-m-d') }}
  </div>
</div>

      <div class="col-md-12">
        <label class="form-label">الملاحظات</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes',$memorization->notes) }}</textarea>
      </div>
    </div>

    <button class="btn btn-primary mt-3">تحديث</button>
    <a href="{{ route('teacher.memorization.index') }}" class="btn btn-secondary mt-3">رجوع</a>
  </form>
</div>
@endsection

@extends('teacher.master')
@section('title','إضافة تقرير')

@section('content')
<div class="container mt-3">
  <h3 class="mb-3">إضافة تقرير جديد</h3>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('teacher.reports.store') }}">
    @csrf

    {{-- عرض المركز للمعلم للعلم فقط --}}
    <div class="mb-3">
      <label class="form-label">المركز</label>
      <input type="text" class="form-control" value="{{ $center->name ?? '—' }}" disabled>
      {{-- إن كنت تحتاجه في JS فقط --}}
      <input type="hidden" name="center_id" value="{{ $center->id ?? '' }}">
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">العنوان</label>
        <input type="text" class="form-control" name="title" required value="{{ old('title') }}">
      </div>

      <div class="col-md-3">
        <label class="form-label">النوع</label>
        <select class="form-select" name="type" required>
          <option value="weekly">أسبوعي</option>
          <option value="monthly">شهري</option>
          <option value="incident">حالة/ملاحظة</option>
          <option value="term">فصلي</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">المجموعة (ضمن مركزك)</label>
        <select class="form-select" name="group_id">
          <option value="">—</option>
          @forelse($groups as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
          @empty
            {{-- لا مجموعات --}}
          @endforelse
        </select>
        @if($groups->isEmpty())
          <small class="text-muted">لا توجد مجموعات مرتبطة بك في مركزك.</small>
        @endif
      </div>

      <div class="col-md-3">
        <label class="form-label">من تاريخ</label>
        <input type="date" name="period_start" class="form-control" value="{{ old('period_start') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label">إلى تاريخ</label>
        <input type="date" name="period_end" class="form-control" value="{{ old('period_end') }}">
      </div>

      <div class="col-12">
        <label class="form-label">محتوى التقرير</label>
        <textarea class="form-control" name="body" rows="7" placeholder="ملخص الحفظ، الحضور، السلوك، التوصيات …">{{ old('body') }}</textarea>
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-success">إرسال للمراجعة</button>
        <a href="{{ route('teacher.reports.index') }}" class="btn btn-outline-secondary">رجوع</a>
      </div>
    </div>
  </form>
</div>
@endsection

@extends('supervisor.master')
@section('title','عرض تقرير')

@section('content')
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ $report->title }}</h3>
    <a href="{{ route('supervisor.reports.index') }}" class="btn btn-outline-secondary">رجوع</a>
  </div>

  <div class="mb-3">
    <span class="badge bg-light text-dark">{{ $report->teacher->name ?? '—' }}</span>
    <span class="badge bg-light text-dark">{{ $report->center->name ?? '—' }}</span>
    <span class="badge bg-light text-dark">{{ $report->group->name ?? '—' }}</span>
    <span class="badge bg-light text-dark">{{ strtoupper($report->type) }}</span>
    <span class="badge {{ $report->status=='pending' ? 'badge-pending' : ($report->status=='approved'?'badge-approved':'badge-rejected') }}">
      {{ $report->status=='pending' ? 'قيد المراجعة' : ($report->status=='approved'?'معتمد':'مرفوض') }}
    </span>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      {!! nl2br(e($report->body)) !!}
    </div>
  </div>

  <div class="d-flex gap-2">
    @if($report->status=='pending')
      <form action="{{ route('supervisor.reports.approve',$report) }}" method="POST">@csrf
        <button class="btn btn-success"><i class="bi bi-check2-circle"></i> اعتماد</button>
      </form>

      <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
        <i class="bi bi-x-circle"></i> رفض
      </button>
    @endif
  </div>
</div>

{{-- مودال رفض --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true" dir="rtl">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('supervisor.reports.reject',$report) }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">رفض التقرير #{{ $report->id }}</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">سبب الرفض / الملاحظات</label>
          <textarea class="form-control" name="review_notes" rows="4" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-danger">رفض</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

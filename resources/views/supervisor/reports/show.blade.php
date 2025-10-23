@extends('supervisor.master')
@section('title','عرض تقرير')

@section('content')
<div class="container mt-4">

  {{-- Header --}}
  <div class="rounded-3 p-3 p-md-4 mb-4 border" style="border-color:#27b05a33 !important; background: linear-gradient(180deg,#27b05a0F,#ffffff 30%);">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#27b05a1a;border:1px solid #27b05a33;">
          <i class="bi bi-file-earmark-text" style="color:#27b05a;font-size:18px"></i>
        </div>
        <div>
          <h3 class="mb-0 fw-bold" style="letter-spacing:.2px">{{ $report->title }}</h3>
          <small class="text-muted">#{{ $report->id }}</small>
        </div>
      </div>

      <a href="{{ route('supervisor.reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-right-short"></i> رجوع
      </a>
    </div>
  </div>

  {{-- Meta Badges --}}
  <div class="d-flex flex-wrap gap-2 mb-3">
    <span class="chip">
      <i class="bi bi-person-badge"></i> {{ $report->teacher->name ?? '—' }}
    </span>
    <span class="chip">
      <i class="bi bi-building"></i> {{ $report->center->name ?? '—' }}
    </span>
    <span class="chip">
      <i class="bi bi-people"></i> {{ $report->group->name ?? '—' }}
    </span>
    <span class="chip">
      <i class="bi bi-tag"></i> {{ strtoupper($report->type) }}
    </span>

    @php
      $statusClass = $report->status=='pending' ? 'badge-pending' : ($report->status=='approved' ? 'badge-approved' : 'badge-rejected');
      $statusText  = $report->status=='pending' ? 'قيد المراجعة' : ($report->status=='approved' ? 'معتمد' : 'مرفوض');
    @endphp
    <span class="status-chip {{ $statusClass }}">
      <i class="bi {{ $report->status=='pending' ? 'bi-hourglass-split' : ($report->status=='approved' ? 'bi-check-circle' : 'bi-x-circle') }}"></i>
      {{ $statusText }}
    </span>
  </div>

  {{-- Body Card --}}
  <div class="card shadow-sm mb-3 border-0">
    <div class="card-header bg-white border-0 pb-0">
      <h6 class="text-muted mb-0"><i class="bi bi-journal-text"></i> نص التقرير</h6>
    </div>
    <div class="card-body pt-2">
      <div class="report-body">
        {!! nl2br(e($report->body)) !!}
      </div>
    </div>
    @if($report->period_start || $report->period_end)
      <div class="card-footer bg-white border-0 pt-0">
        <small class="text-muted">
          <i class="bi bi-calendar3"></i>
          الفترة:
          {{ $report->period_start ? $report->period_start->format('Y-m-d') : '—' }}
          —
          {{ $report->period_end ? $report->period_end->format('Y-m-d') : '—' }}
        </small>
      </div>
    @endif
  </div>

  {{-- Actions --}}
  @if($report->status=='pending')
    <div class="d-flex gap-2 flex-wrap">
      <form action="{{ route('supervisor.reports.approve',$report) }}" method="POST" class="m-0">
        @csrf
        <button class="btn btn-success-soft">
          <i class="bi bi-check2-circle"></i> اعتماد
        </button>
      </form>

      <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
        <i class="bi bi-x-circle"></i> رفض
      </button>
    </div>
  @endif

</div>

{{-- Modal: رفض --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true" dir="rtl">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header" style="border-bottom:1px solid #27b05a22;">
        <h5 class="modal-title"><i class="bi bi-x-octagon"></i> رفض التقرير #{{ $report->id }}</h5>
        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('supervisor.reports.reject',$report) }}">
        @csrf
        <div class="modal-body">
          <label class="form-label fw-semibold">سبب الرفض / الملاحظات</label>
          <textarea class="form-control" name="review_notes" rows="4" required placeholder="اكتب سبب الرفض بشكل واضح..."></textarea>
        </div>
        <div class="modal-footer d-flex justify-content-between">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-x-circle"></i> رفض
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')
<style>
  /* لون الهوية */
  :root { --brand: #27b05a; }

  /* شارة وصفية عامة (Chip) */
  .chip{
    display:inline-flex; align-items:center; gap:.4rem;
    background:#f8f9fa; color:#222; border:1px solid #e9ecef;
    border-radius:999px; padding:.35rem .7rem; font-size:.85rem;
  }
  .chip i{ color:var(--brand); }

  /* شارة حالة واضحة */
  .status-chip{
    display:inline-flex; align-items:center; gap:.4rem;
    border-radius:999px; padding:.35rem .7rem; font-size:.85rem; font-weight:600;
  }
  .badge-pending { background:#fff3cd; color:#8a6d3b; border:1px solid #ffe49c; }
  .badge-approved{ background:#e9f7ef; color:#1c7c45; border:1px solid #bfe7cf; }
  .badge-rejected{ background:#fdecea; color:#b23c34; border:1px solid #f5b5ae; }

  /* نص التقرير */
  .report-body{
    line-height:1.9;
    font-size:1rem;
    color:#2c2c2c;
    padding: .25rem .1rem;
  }
  .report-body p{ margin-bottom: .8rem; }

  /* زر نجاح خاص بالعلامة التجارية */
  .btn-success-soft{
    background: var(--brand);
    border: 1px solid #219b50;
    color:#fff;
    box-shadow: 0 4px 10px rgba(39,176,90,.18);
  }
  .btn-success-soft:hover{
    background:#219e55; border-color:#1d8b4c; color:#fff;
    transform: translateY(-1px);
  }

  /* تحسينات صغيرة */
  .card { border-radius: 14px; }
  .card .card-header h6 { color:#6c757d; }
  .modal-content { border-radius: 14px; box-shadow: 0 12px 30px rgba(0,0,0,.08); }
</style>
@endsection

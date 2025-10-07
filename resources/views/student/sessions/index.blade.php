@extends('student.master')
@section('title','جلساتي')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
  .filters{background:linear-gradient(180deg,#EAF7EE,#F6FFFA);border:1px solid #e6f3ea;border-radius:14px;padding:14px;margin:16px 0}
  .session-card{border:1px solid #e6f3ea;border-radius:14px}
  .soon{background:#d8f3dc;color:#1b4332;border:1px solid #b7e4c7;border-radius:8px;padding:2px 8px;font-size:.8rem}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
      <h4 class="mb-0"> الجلسات عن بُعد</h4>
      <small class="text-muted">جلسات معلّميك بحسب مجموعاتك</small>
    </div>
    <div>
      <a href="{{ route('student.remote-sessions.index') }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-arrow-repeat"></i> تحديث
      </a>
    </div>
  </div>

  {{-- فلاتر بسيطة --}}
  <form class="filters" method="GET" action="{{ route('student.remote-sessions.index') }}">
    <div class="row g-2">
      <div class="col-md-4">
        <label class="form-label mb-1">المعلّم</label>
        <select class="form-select" name="teacher_id">
          <option value="">الكل</option>
          @foreach($teachers as $t)
            <option value="{{ $t->id }}" @selected(request('teacher_id')==$t->id)>{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">من</label>
        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">إلى</label>
        <input type="date" name="to" class="form-control" value="{{ request('to') }}">
      </div>
      <div class="col-md-2 d-flex align-items-end gap-2">
        <button class="btn btn-success w-100"><i class="bi bi-sliders"></i> تطبيق</button>
      </div>
    </div>
  </form>

  @if($sessions->count())
    <div class="row g-3 mt-4">
      @foreach($sessions as $s)
      @php
        $isUpcoming = optional($s->start_time)->isFuture();
        $canJoin    = $s->join_url && $s->start_time && now()->between($s->start_time->copy()->subMinutes(10), $s->start_time->copy()->addMinutes(($s->duration ?? 60)+10));
      @endphp
      <div class="col-lg-6">
        <div class="card session-card shadow-sm h-100">
          <div class="card-body d-flex flex-column gap-2">
            <div class="d-flex align-items-center justify-content-between">
              <div class="fw-semibold">{{ $s->title ?? 'جلسة' }}</div>
              @if($isUpcoming)
                <span class="soon">قريبة</span>
              @endif
            </div>

            <div class="small text-muted">
              <i class="bi bi-person-badge"></i> المعلّم: <strong>{{ $s->teacher?->name ?? '—' }}</strong><br>
              @if($s->start_time)
                <i class="bi bi-calendar-event"></i>
                {{ $s->start_time->format('Y-m-d H:i') }}
                @if($s->duration) — مدة: {{ $s->duration }} دقيقة @endif
              @endif
            </div>

            <div class="mt-2 d-flex gap-2">
              <a href="{{ $s->join_url ?: '#' }}"
                 class="btn btn-success btn-sm {{ $canJoin ? '' : 'disabled' }}"
                 target="_blank" rel="noopener">
                 انضم للجلسة
              </a>
              @if($s->start_url && auth()->user()->isTeacher() && auth()->id()==$s->teacher_id)
                <a href="{{ $s->start_url }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener">
                  بدء (للمعلّم)
                </a>
              @endif
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-3">
      {{ $sessions->withQueryString()->links() }}
    </div>
  @else
    <div class="alert alert-light border text-muted mt-3">
      لا توجد جلسات لمعلّميك حاليًا.
    </div>
  @endif
</div>
@endsection

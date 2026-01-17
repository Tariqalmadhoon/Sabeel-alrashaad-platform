@extends('supervisor.master')
@section('title','نتائج التقييمات')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
  .stats{display:grid;grid-template-columns:repeat(4,minmax(180px,1fr));gap:12px}
  .card-stat{background:linear-gradient(180deg,#F7FFFB,#EAF7EE);border:1px solid #e6f3ea;border-radius:14px;padding:14px}
  .card-stat .lbl{font-size:.85rem;color:#059669}
  .card-stat .val{font-weight:800;font-size:1.25rem}
  .filters{background:linear-gradient(180deg,#EAF7EE,#F6FFFA);border:1px solid #e6f3ea;border-radius:14px;padding:14px;margin:16px 0}
  .table thead th{background:#059669;color:#fff;border-color:#059669}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
      <h4 class="mb-0">📌 نتائج التقييمات – مركز المشرف</h4>
      <small class="text-muted">عرض تقييمات طلاب المعلمين التابعين للمركز</small>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('supervisor.evaluations.export', request()->query()) }}" class="btn btn-outline-success">
        <i class="bi bi-filetype-csv"></i> تصدير CSV
      </a>
    </div>
  </div>

  <div class="stats mt-3">
    <div class="card-stat">
      <div class="lbl">إجمالي التقييمات</div>
      <div class="val">{{ $total ?? 0 }}</div>
    </div>
    <div class="card-stat">
      <div class="lbl">متوسط التجويد</div>
      <div class="val">{{ $avg_tajweed ?? '-' }}</div>
    </div>
    <div class="card-stat">
      <div class="lbl">متوسط الحفظ/المراجعة</div>
      <div class="val">{{ $avg_mem_rev ?? '-' }}</div>
    </div>
    <div class="card-stat">
      <div class="lbl">الحضور هذا الأسبوع</div>
      <div class="val">{{ $attendance_week ?? 0 }}</div>
    </div>
  </div>

  <form class="filters" method="GET" action="{{ route('supervisor.evaluations.index') }}">
    <div class="row g-2">
      <div class="col-md-3">
        <label class="form-label mb-1">المعلم</label>
        <select class="form-control" name="teacher_id">
          <option value="">الكل</option>
          @foreach($teachers as $t)
            <option value="{{ $t->id }}" @selected(request('teacher_id')==$t->id)>{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">المجموعة</label>
        <select class="form-control" name="group_id">
          <option value="">الكل</option>
          @foreach($groups as $g)
            <option value="{{ $g->id }}" @selected(request('group_id')==$g->id)>{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">الطالب</label>
        <select class="form-control" name="student_id">
          <option value="">الكل</option>
          @foreach($students as $s)
            <option value="{{ $s->id }}" @selected(request('student_id')==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">النوع</label>
        <select class="form-control" name="type">
          <option value="">الكل</option>
          <option value="tajweed" @selected(request('type')=='tajweed')>تجويد</option>
          <option value="memorization" @selected(request('type')=='memorization')>حفظ</option>
          <option value="revision" @selected(request('type')=='revision')>مراجعة</option>
          <option value="attendance" @selected(request('type')=='attendance')>حضور</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">من تاريخ</label>
        <input type="date" class="form-control" name="from" value="{{ request('from') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">إلى تاريخ</label>
        <input type="date" class="form-control" name="to" value="{{ request('to') }}">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-success w-100"><i class="bi bi-sliders"></i> تطبيق</button>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <a href="{{ route('supervisor.evaluations.index') }}" class="btn btn-outline-secondary w-100">
          <i class="bi bi-x-circle"></i> تصفية
        </a>
      </div>
    </div>
  </form>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>التاريخ</th>
            <th>المعلم</th>
            <th>الطالب</th>
            <th>النوع</th>
            <th>الدرجات</th>
            <th>ملاحظات</th>
          </tr>
        </thead>
        <tbody>
          @forelse($evaluations as $ev)
            <tr>
              <td>{{ $loop->iteration + ($evaluations->currentPage()-1)*$evaluations->perPage() }}</td>
              <td><span class="badge text-bg-success">{{ \Carbon\Carbon::parse($ev->date)->format('Y-m-d') }}</span></td>
              <td>{{ $ev->teacher->name ?? '—' }}</td>
              <td>{{ $ev->student->name ?? '—' }}</td>
              <td>
                @php $typeLabel = ['tajweed'=>'تجويد','memorization'=>'حفظ','revision'=>'مراجعة','attendance'=>'حضور'][$ev->type] ?? $ev->type; @endphp
                <span class="badge bg-success">{{ $typeLabel }}</span>
              </td>
              <td class="small">
                تجويد: <b>{{ $ev->tajweed ?? '-' }}</b> ·
                حفظ: <b>{{ $ev->memorization ?? '-' }}</b> ·
                مراجعة: <b>{{ $ev->revision ?? '-' }}</b> ·
                حضور: <b>{{ $ev->attendance ?? '-' }}</b>
              </td>
              <td class="text-truncate" style="max-width:260px">{{ $ev->notes }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">لا توجد بيانات مطابقة.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $evaluations->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection

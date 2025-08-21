@extends('supervisor.master')

@section('title', 'تفاصيل المجموعة')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  :root{
    --primary:#12a632;
    --primary-dark:#0e8a29;
    --ink:#1a1a1a;
    --muted:#6b7280;
    --chip:#eef6ff;
  }

  .hero {
    border-radius: 18px;
    background: radial-gradient(1200px 500px at 20% -10%, rgba(18,166,50,.18), transparent 70%),
                linear-gradient(135deg, #fff, #fbfdfb 60%);
    box-shadow: 0 14px 32px rgba(0,0,0,.06);
    overflow: hidden;
  }
  .hero .title{
    font-size: 2.1rem; font-weight: 900; color: var(--primary-dark);
  }
  .hero .sub{
    color: var(--muted); font-weight: 600; letter-spacing: .2px;
  }
  .chip{
    display:inline-flex; align-items:center; gap:.4rem;
    background: var(--chip); color:#0b5ed7; padding:.45rem .7rem; border-radius: 999px; font-weight:700; font-size:.9rem;
  }
  .stat{
    border-radius: 14px; background:#fff; box-shadow: 0 10px 24px rgba(0,0,0,.05);
    padding: 1rem; height: 100%;
  }
  .stat .label{ color: var(--muted); font-size:.9rem; }
  .stat .value{ font-size:1.4rem; font-weight: 900; color: var(--ink); }

  .cardX{
    border: none; border-radius: 16px; background: #fff; box-shadow: 0 12px 28px rgba(0,0,0,.07);
  }
  .toolbar .form-control{ border-radius: 12px; padding:.6rem .9rem; }
  .table-responsive{ border-radius: 12px; overflow:auto; }
  table.table{ margin:0; min-width: 820px; }
  thead th{
    background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color:#fff; border:none;
    position: sticky; top:0; z-index: 2;
  }
  tbody td{ vertical-align: middle !important; }
  .avatar{
    width:40px; height:40px; border-radius: 50%; display:inline-grid; place-items:center; font-weight:800;
    background: #eaf3ff; color:#0b5ed7;
  }
  .badge-status{
    padding:.35rem .6rem; border-radius: 10px; font-weight: 700;
  }
  .status-active{ background:#e6f7ed; color:#0f7a37; }
  .status-pending{ background:#fff7e6; color:#b15a00; }
  .status-suspended{ background:#ffebee; color:#b71c1c; }

  /* ===== Animations / Transitions ===== */
  /* دخول الصفحة */
  .page-root { opacity: 0; transform: translateY(10px) scale(.985); }
  .page-root.page-enter { opacity: 1; transform: none; transition: opacity .5s ease, transform .6s cubic-bezier(.2,.7,.2,1); }

  /* ظهور العناصر (Reveal) */
  .reveal { opacity: 0; transform: translateY(12px); will-change: opacity, transform; }
  .reveal.in { opacity: 1; transform: none; transition: opacity .6s ease, transform .6s ease; }

  /* تأخيرات جاهزة */
  .delay-1 { transition-delay: .06s; }
  .delay-2 { transition-delay: .12s; }
  .delay-3 { transition-delay: .18s; }
  .delay-4 { transition-delay: .24s; }
  .delay-5 { transition-delay: .30s; }

  /* ستَجِر لصفوف الجدول */
  #studentsTable tbody tr { opacity: 0; transform: translateY(8px); transition: opacity .45s ease, transform .45s ease; }
  #studentsTable tbody tr.show { opacity: 1; transform: none; }

  /* حركات خفيفة */
  .cardX, .stat, .hero { transition: transform .25s ease, box-shadow .25s ease; }
  .cardX:hover, .stat:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(0,0,0,.08); }
  .chip { transition: transform .2s ease; }
  .chip:hover { transform: translateY(-1px); }

  /* احترام تقليل الحركة */
  @media (prefers-reduced-motion: reduce) {
    .page-root, .reveal, #studentsTable tbody tr, .cardX, .stat, .hero, .chip {
      transition: none !important; transform: none !important; opacity: 1 !important;
    }
  }
</style>

<div class="container-fluid py-4 page-root">
  <!-- رأس الصفحة -->
  <div class="hero p-4 p-lg-5 mb-4 reveal delay-1">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
      <div>
        <div class="sub mb-1"><i class="bi bi-people me-1"></i> المجموعة</div>
        <h1 class="title mb-2">{{ $group->name }}</h1>
        <div class="d-flex flex-wrap gap-2">
          <span class="chip"><i class="bi bi-award"></i> المعلم: {{ $group->teacher->name ?? '—' }}</span>
          <span class="chip"><i class="bi bi-building"></i> المركز: {{ $group->center->name ?? '—' }}</span>
          <span class="chip"><i class="bi bi-layers"></i> المستوى: {{ $group->level ?? '—' }}</span>
        </div>
      </div>
      <div class="text-lg-end">
        @php
          $days = is_array($group->days) ? implode('، ', $group->days) : ($group->days ?? '—');
          $start = $group->start_time ? \Illuminate\Support\Carbon::parse($group->start_time)->format('H:i') : '—';
          $end   = $group->end_time ? \Illuminate\Support\Carbon::parse($group->end_time)->format('H:i') : '—';
        @endphp
        <div class="mb-2">
          <span class="chip"><i class="bi bi-calendar2-week"></i> الأيام: {{ $days }}</span>
        </div>
        <div>
          <span class="chip"><i class="bi bi-clock-history"></i> {{ $start }} – {{ $end }}</span>
        </div>
      </div>
    </div>
  </div>

  <!-- إحصائيات سريعة -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
      <div class="stat reveal delay-2">
        <div class="label mb-1"><i class="bi bi-person-check me-1"></i> عدد الطلاب</div>
        <div class="value">{{ $group->students->count() }}</div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="stat reveal delay-3">
        <div class="label mb-1"><i class="bi bi-award me-1"></i> المعلم</div>
        <div class="value">{{ $group->teacher->name ?? '—' }}</div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="stat reveal delay-4">
        <div class="label mb-1"><i class="bi bi-building me-1"></i> المركز</div>
        <div class="value">{{ $group->center->name ?? '—' }}</div>
      </div>
    </div>
  </div>

  <!-- قائمة الطلاب -->
  <div class="cardX reveal delay-5">
    <div class="card-body">

      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <h5 class="m-0 fw-bold text-success"><i class="bi bi-list-check me-1"></i> طلاب المجموعة</h5>
        <div class="input-group" style="max-width: 340px;">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="studentSearch" type="text" class="form-control" placeholder="ابحث بالاسم أو الحالة...">
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover mb-0" id="studentsTable">
          <thead>
            <tr>
              <th>#</th>
              <th>الطالب</th>
              <th>الهاتف</th>
              <th>تاريخ الالتحاق</th>
              <th>الحالة</th>
            </tr>
          </thead>
          <tbody>
          @forelse ($group->students as $student)
            @php
              $enrollmentDate = $student->pivot->enrollment_date
                ? \Illuminate\Support\Carbon::parse($student->pivot->enrollment_date)->format('Y-m-d')
                : '—';
              $status = $student->pivot->status ?? '—';
              $statusClass = match($status){
                'active'    => 'badge-status status-active',
                'pending'   => 'badge-status status-pending',
                'suspended' => 'badge-status status-suspended',
                default     => 'badge-status'
              };
              $initials = mb_substr($student->name, 0, 1, 'UTF-8');
            @endphp
            <tr>
              <td class="fw-bold text-secondary">{{ $loop->iteration }}</td>
              <td class="fw-semibold">
                <span class="avatar me-2">{{ $initials }}</span>
                {{ $student->name }}
              </td>
              <td>{{ $student->phone ?? '—' }}</td>
              <td><i class="bi bi-calendar3 me-1"></i>{{ $enrollmentDate }}</td>
              <td><span class="{{ $statusClass }}">{{ $status }}</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5 text-muted">
                <i class="bi bi-inbox me-2"></i> لا يوجد طلاب مسجلون في هذه المجموعة.
              </td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mt-3">
    <a href="{{ url()->previous() }}" class="btn btn-outline-success">
      <i class="bi bi-arrow-right"></i> رجوع
    </a>
  </div>

</div>

<script defer>
document.addEventListener('DOMContentLoaded', function(){
  // دخول الصفحة
  const root = document.querySelector('.page-root');
  if (root) requestAnimationFrame(() => root.classList.add('page-enter'));

  // ظهور العناصر عند التمرير
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // ستَجِر لصفوف الجدول
  const rows = Array.from(document.querySelectorAll('#studentsTable tbody tr'))
    .filter(r => !r.querySelector('td[colspan]')); // استبعد صف "لا يوجد طلاب"
  rows.forEach((row, i) => setTimeout(() => row.classList.add('show'), 80 * i));

  // فلترة الطلاب
  const input = document.getElementById('studentSearch');
  input?.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    rows.forEach(r => {
      r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});
</script>
@endsection

@extends('admin.master')
@section('title', 'الجلسات عن بُعد')

@section('content')
<div class="container-fluid py-3">

  {{-- العنوان + شريط الأدوات --}}
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
    <h4 class="mb-0">
      <i class="fas fa-video me-2"></i> جلسات عن بُعد
      <span class="badge bg-success" style="color:aliceblue;">{{ $remoteSession->count() }}</span>
    </h4>

    <div class="d-flex gap-2 flex-wrap">
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-search"></i></span>
        <input id="tableSearch" type="search" class="form-control" placeholder="ابحث داخل الجدول (العنوان، المعلّم، المعرّف…)" />
      </div>
      <select id="teacherFilter" class="form-control" style="min-width:220px">
        <option value="">فلتر حسب المعلّم (اختياري)</option>
        @php
          $teacherNames = $remoteSession->map(fn($s) => optional($s->teacher)->name ?? ('#'.$s->teacher_id))->unique()->values();
        @endphp
        @foreach($teacherNames as $tname)
          <option value="{{ $tname }}">{{ $tname }}</option>
        @endforeach
      </select>
    </div>
  </div>

  {{-- الجدول --}}
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table id="sessionsTable" class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:70px">#</th>
              <th>المعلّم</th>
              <th>العنوان</th>
              <th>وقت البدء</th>
              <th>المدة (د)</th>
              <th>Meeting ID</th>
              <th>الروابط</th>
              <th>تاريخ الإنشاء</th>
              <th style="width:110px">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            @forelse($remoteSession as $s)
              @php
                $teacherName = optional($s->teacher)->name ?? null;
                $teacherLabel = $teacherName ?: ('ID '.$s->teacher_id);
                $duration = (int)($s->duration ?? 0);
                $meta = is_string($s->meta) ? $s->meta : json_encode($s->meta, JSON_UNESCAPED_UNICODE);
              @endphp
              <tr data-search-text="{{ strtolower(
                    trim(($s->id ?? '').' '.($teacherName ?? '').' '.$s->teacher_id.' '.($s->title ?? '').' '.($s->meeting_id ?? ''))
                  ) }}"
                  data-teacher="{{ $teacherName ?: '#'.$s->teacher_id }}">
                <td style="color: white;"><span class="badge bg-dark">{{ $s->id }}</span></td>

                <td>
                  <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-chalkboard-teacher text-success"></i>
                    <span class="fw-semibold">{{ $teacherLabel }}</span>
                  </div>
                </td>

                <td class="text-truncate" style="max-width:220px">
                  {{ $s->title ?? '—' }}
                </td>

                <td>
                  {{-- يُفضّل تنسيق التاريخ بـ->format لو كان Carbon --}}
                  {{ optional($s->start_time)->format('Y-m-d H:i') ?? ($s->start_time ?? '—') }}
                </td>

                <td>
                  <span class="badge bg-primary" style="color: white">{{ $duration }}</span>
                </td>

                <td><code>{{ $s->meeting_id ?? '—' }}</code></td>

                <td>
                  <div class="d-flex flex-wrap gap-2">
                    @if(!empty($s->join_url))
                      <a href="{{ $s->join_url }}" target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-door-open"></i> Join
                      </a>
                      <button type="button"
                              class="btn btn-sm btn-outline-secondary copy-btn"
                              data-copy="{{ $s->join_url }}">
                        <i class="far fa-copy"></i>
                      </button>
                    @endif
                    {{-- @if(!empty($s->start_url))
                      <a href="{{ $s->start_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-play"></i> Start
                      </a>
                      <button type="button"
                              class="btn btn-sm btn-outline-secondary copy-btn"
                              data-copy="{{ $s->start_url }}">
                        <i class="far fa-copy"></i>
                      </button>
                    @endif --}}
                  </div>
                </td>

                <td>{{ optional($s->created_at)->format('Y-m-d H:i') ?? ($s->created_at ?? '—') }}</td>

                <td>
                  <div class="btn-group">
                    <button class="btn btn-sm btn-outline-dark meta-btn"
                            data-meta='@json($meta, JSON_UNESCAPED_UNICODE)'>
                      <i class="fas fa-code"></i> meta
                    </button>
                    {{-- مكان لأزرار تعديل/حذف إن أحببت --}}
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                  لا توجد جلسات مُسجَّلة حتى الآن.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- Modal عرض meta --}}
<div class="modal fade" id="metaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title"><i class="fas fa-code me-2"></i> تفاصيل Meta</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <div class="modal-body">
        <pre id="metaPre" class="mb-0" style="white-space:pre-wrap; direction:ltr;"></pre>
      </div>
    </div>
  </div>
</div>

@endsection

@section('css')
<style>
  /* تحسينات بسيطة */
  #sessionsTable tbody tr:hover { background: rgba(16,185,129,.06); }
  .table td, .table th { vertical-align: middle; }
</style>
@endsection

@section('js')
<script>
(function () {
  const q = document.getElementById('tableSearch');
  const teacherFilter = document.getElementById('teacherFilter');
  const rows = Array.from(document.querySelectorAll('#sessionsTable tbody tr'));

  function normalize(s){ return (s||'').toString().trim().toLowerCase(); }

  function applyFilters(){
    const text = normalize(q.value);
    const teacher = normalize(teacherFilter.value);

    let visibleCount = 0;
    rows.forEach(tr => {
      const hay = tr.getAttribute('data-search-text') || '';
      const t   = normalize(tr.getAttribute('data-teacher'));

      const matchText = !text || hay.includes(text);
      const matchTeacher = !teacher || t === teacher;

      const show = matchText && matchTeacher;
      tr.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });
  }

  q.addEventListener('input', applyFilters);
  teacherFilter.addEventListener('change', applyFilters);

  // نسخ إلى الحافظة
  document.addEventListener('click', function(e){
    const btn = e.target.closest('.copy-btn');
    if(!btn) return;
    const val = btn.getAttribute('data-copy');
    if (!navigator.clipboard) {
      // fallback
      const ta = document.createElement('textarea');
      ta.value = val;
      document.body.appendChild(ta);
      ta.select(); document.execCommand('copy');
      document.body.removeChild(ta);
    } else {
      navigator.clipboard.writeText(val);
    }
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('btn-success');
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(() => {
      btn.classList.add('btn-outline-secondary');
      btn.classList.remove('btn-success');
      btn.innerHTML = '<i class="far fa-copy"></i>';
    }, 1200);
  });

  // عرض الميتا
  const metaModal = document.getElementById('metaModal');
  const metaPre   = document.getElementById('metaPre');

  document.addEventListener('click', function(e){
    const btn = e.target.closest('.meta-btn');
    if(!btn) return;
    try {
      let raw = btn.getAttribute('data-meta') || '{}';
      // قد تأتي كسلسلة JSON مضمّنة داخل JSON – نحاول تنسيقها
      if (typeof raw === 'string') {
        try { raw = JSON.parse(raw); } catch { /* ignore */ }
      }
      const formatted = typeof raw === 'string'
        ? raw
        : JSON.stringify(raw, null, 2);

      metaPre.textContent = formatted;
      const modal = new bootstrap.Modal(metaModal);
      modal.show();
    } catch(err) {
      metaPre.textContent = 'لا يمكن قراءة meta.';
      const modal = new bootstrap.Modal(metaModal);
      modal.show();
    }
  });
})();
</script>
@endsection

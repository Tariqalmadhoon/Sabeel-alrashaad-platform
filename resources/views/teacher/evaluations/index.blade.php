@extends('teacher.master')
@section('title','التقييمات')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
  .page-head {
    display:flex; gap:12px; align-items:center; justify-content:space-between; flex-wrap:wrap;
  }
  .stats-grid{
    display:grid; grid-template-columns: repeat(4,minmax(180px,1fr));
    gap:14px; margin-top:12px
  }
  .stat-card{
    background: linear-gradient(180deg, rgba(var(--teacher-green-rgb), 0.06), rgba(var(--teacher-green-rgb), 0.12));
    border:1px solid rgba(var(--teacher-green-rgb), 0.2); border-radius:16px; padding:14px;
  }
  .stat-card .label{font-size:.85rem;color:var(--teacher-green-dark)}
  .stat-card .value{font-size:1.35rem;font-weight:800}
  .filters-bar{
    background: linear-gradient(180deg, rgba(var(--teacher-green-rgb), 0.08), rgba(var(--teacher-green-rgb), 0.14));
    border:1px solid rgba(var(--teacher-green-rgb), 0.2);border-radius:14px;padding:14px; margin:18px 0
  }
  .filters-bar .form-select,.filters-bar .form-control{border-radius:10px}
  .table thead th{background:var(--teacher-green-gradient);color:#fff;border-color:var(--teacher-green)}
  .badge-soft{background:rgba(var(--teacher-green-rgb), 0.16);color:var(--teacher-green-dark);border:1px solid rgba(var(--teacher-green-rgb), 0.25)}
  .actions .btn{border-radius:10px}
  .empty{
    border:2px dashed rgba(var(--teacher-green-rgb), 0.25); border-radius:14px; padding:24px; text-align:center; color:var(--teacher-green-dark)
  }
  @media (max-width: 992px){
    .stats-grid{grid-template-columns: repeat(2,1fr)}
  }
  @media (max-width: 576px){
    .stats-grid{grid-template-columns: 1fr}
  }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

  {{-- رأس الصفحة --}}
  <div class="page-head">
    <div>
      <h4 class="mb-0"> <img style="background: var(--teacher-green-gradient); width:30px; border-radius:5px; padding:2px;" src="{{asset('assets/icon/chart.png')}}" alt=""> التقييمات</h4>
      <small class="text-muted">سجل تقييمات الطلاب (تجويد، حفظ، مراجعة، حضور)</small>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#evaluationModal">
        <i class="bi bi-plus-circle"></i> إضافة تقييم
      </button>
      <a href="{{ route('teacher.evaluations.index') }}" class="btn btn-outline-success">
        <i class="bi bi-arrow-repeat"></i> تحديث
      </a>
    </div>
  </div>

  {{-- كروت إحصائية سريعة --}}
  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">إجمالي التقييمات</div>
      <div class="value">{{ $total ?? '0' }}</div>
      <div class="small text-muted"><i class="bi bi-collection"></i> منذ بداية الفصل</div>
    </div>
    <div class="stat-card">
      <div class="label">متوسط التجويد</div>
      <div class="value">{{ $avg_tajweed ?? '-' }}</div>
      <div class="small text-muted"><i class="bi bi-soundwave"></i> من 100</div>
    </div>
    <div class="stat-card">
      <div class="label">متوسط الحفظ/المراجعة</div>
      <div class="value">{{ $avg_mem_rev ?? '-' }}</div>
      <div class="small text-muted"><i class="bi bi-journal-check"></i> من 100</div>
    </div>
    <div class="stat-card">
      <div class="label">الحضور هذا الأسبوع</div>
      <div class="value">{{ $attendance_week ?? '0' }}</div>
      <div class="small text-muted"><i class="bi bi-calendar-check"></i> جلسات</div>
    </div>
  </div>

  {{-- شريط الفلاتر --}}
  <form class="filters-bar" method="GET" action="{{ route('teacher.evaluations.index') }}">
    <div class="row g-2">
      <div class="col-md-3">
        <label class="form-label mb-1">الطالب</label>
        <select class="form-select" name="student_id">
          <option value="">الكل</option>
          @foreach(($students ?? []) as $s)
            <option value="{{ $s->id }}" @selected(request('student_id')==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label mb-1">النوع</label>
        <select class="form-select" name="type">
          <option value="">الكل</option>
          <option value="tajweed" @selected(request('type')=='tajweed')>تجويد</option>
          <option value="memorization" @selected(request('type')=='memorization')>حفظ</option>
          <option value="revision" @selected(request('type')=='revision')>مراجعة</option>
          <option value="attendance" @selected(request('type')=='attendance')>حضور</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label mb-1">من تاريخ</label>
        <input type="date" class="form-control" name="from" value="{{ request('from') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label mb-1">إلى تاريخ</label>
        <input type="date" class="form-control" name="to" value="{{ request('to') }}">
      </div>
      <div class="col-md-3 d-flex align-items-end gap-2">
        <button class="btn btn-success w-100"><i class="bi bi-sliders"></i> تطبيق</button>
        <a href="{{ route('teacher.evaluations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
      </div>
    </div>
  </form>

  {{-- الجدول --}}
  @if(($evaluations ?? collect())->count())
  <div class="card shadow-sm mt-4">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>التاريخ</th>
              <th>الطالب</th>
              <th>النوع</th>
              <th>الدرجات</th>
              <th>ملاحظات</th>
              <th class="text-center">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            @foreach($evaluations as $ev)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td><span style="color:black;" class="badge badge-soft">{{ \Carbon\Carbon::parse($ev->date)->format('Y-m-d') }}</span></td>
                <td>{{ $ev->student->name ?? '—' }}</td>
                <td>
                  @php
                    $typeLabel = [
                      'tajweed'=>'تجويد','memorization'=>'حفظ','revision'=>'مراجعة','attendance'=>'حضور'
                    ][$ev->type] ?? $ev->type;
                  @endphp
                  <span class="badge bg-success">{{ $typeLabel }}</span>
                </td>
                <td>
                  <div class="small">
                    <i class="bi bi-soundwave"></i> تجويد: <strong>{{ $ev->tajweed ?? '-' }}</strong> ·
                    <i class="bi bi-journal-text"></i> حفظ: <strong>{{ $ev->memorization ?? '-' }}</strong> ·
                    <i class="bi bi-arrow-repeat"></i> مراجعة: <strong>{{ $ev->revision ?? '-' }}</strong> ·
                    <i class="bi bi-person-check"></i> حضور: <strong>{{ $ev->attendance ?? '-' }}</strong>
                  </div>
                </td>
                <td class="text-truncate" style="max-width:240px">{{ $ev->notes }}</td>
                <td class="text-center actions">
                  <button class="btn btn-light btn-sm"
                          data-bs-toggle="modal"
                          data-bs-target="#evaluationModal"
                          data-mode="edit"
                          data-id="{{ $ev->id }}"
                          data-student="{{ $ev->student_id }}"
                          data-type="{{ $ev->type }}"
                          data-tajweed="{{ $ev->tajweed }}"
                          data-memorization="{{ $ev->memorization }}"
                          data-revision="{{ $ev->revision }}"
                          data-attendance="{{ $ev->attendance }}"
                          data-notes="{{ $ev->notes }}"
                          data-date="{{ $ev->date }}">
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  <form class="d-inline" method="POST" action="{{ route('teacher.evaluations.destroy',$ev->id) }}"
                        onsubmit="return confirm('حذف التقييم؟');">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    @if(method_exists(($evaluations),'links'))
      <div class="card-footer">
        {{ $evaluations->withQueryString()->links() }}
      </div>
    @endif
  </div>
  @else
    <div class="empty my-4">
      <div class="mb-2"><i class="bi bi-emoji-neutral fs-3"></i></div>
      لا توجد تقييمات بعد. استخدم زر <strong>إضافة تقييم</strong> بالأعلى.
    </div>
  @endif

</div>

{{-- Modal: إضافة/تعديل تقييم --}}
<div class="modal fade" id="evaluationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form id="evaluationForm" method="POST" action="{{ route('teacher.evaluations.store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="modal-header">
          <h5 class="modal-title"><span id="modalTitle">إضافة تقييم</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">الطالب</label>
              <select class="form-select" name="student_id" required>
                <option value="">— اختر —</option>
                @foreach(($students ?? []) as $s)
                  <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">التاريخ</label>
              <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">النوع</label>
              <select class="form-select" name="type" required>
                <option value="tajweed">تجويد</option>
                <option value="memorization">حفظ</option>
                <option value="revision">مراجعة</option>
                <option value="attendance">حضور</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">درجة التجويد</label>
              <input type="number" name="tajweed" class="form-control" min="0" max="100" placeholder="0 - 100">
            </div>
            <div class="col-md-3">
              <label class="form-label">درجة الحفظ</label>
              <input type="number" name="memorization" class="form-control" min="0" max="100" placeholder="0 - 100">
            </div>
            <div class="col-md-3">
              <label class="form-label">درجة المراجعة</label>
              <input type="number" name="revision" class="form-control" min="0" max="100" placeholder="0 - 100">
            </div>
            <div class="col-md-3">
              <label class="form-label">الحضور</label>
              <select class="form-select" name="attendance">
                <option value="">—</option>
                <option value="1">حضر</option>
                <option value="0">غاب</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label">ملاحظات</label>
              <textarea name="notes" rows="3" class="form-control" placeholder="ملاحظات سلوكية/أخطاء متكررة/مستوى الأداء..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <div class="form-text">
            <i class="bi bi-info-circle"></i> الحقول تقبل الإدخال حسب نوع التقييم. اترك غير المهم فارغًا.
          </div>
          <div>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
            <button class="btn btn-success" id="submitBtn">
              <i class="bi bi-check2-circle"></i> حفظ
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  // تبديل المودال بين إضافة وتعديل
  const modal = document.getElementById('evaluationModal');
  if(!modal) return;

  modal.addEventListener('show.bs.modal', function (ev) {
    const btn = ev.relatedTarget;
    const form = document.getElementById('evaluationForm');
    const methodInput = document.getElementById('formMethod');
    const titleSpan = document.getElementById('modalTitle');

    // وضع "إضافة" الافتراضي
    form.reset();
    form.action = "{{ route('teacher.evaluations.store') }}";
    methodInput.value = 'POST';
    titleSpan.textContent = 'إضافة تقييم';

    if(btn && btn.getAttribute('data-mode') === 'edit'){
      // تعبئة القيم
      titleSpan.textContent = 'تعديل تقييم';
      const id = btn.getAttribute('data-id');
      form.action = "{{ route('teacher.evaluations.update', ':id') }}".replace(':id', id);
      methodInput.value = 'PUT';

      form.querySelector('[name=student_id]').value = btn.getAttribute('data-student') || '';
      form.querySelector('[name=type]').value       = btn.getAttribute('data-type') || '';
      form.querySelector('[name=tajweed]').value    = btn.getAttribute('data-tajweed') || '';
      form.querySelector('[name=memorization]').value = btn.getAttribute('data-memorization') || '';
      form.querySelector('[name=revision]').value   = btn.getAttribute('data-revision') || '';
      form.querySelector('[name=attendance]').value = btn.getAttribute('data-attendance') || '';
      form.querySelector('[name=date]').value       = btn.getAttribute('data-date') || '';
      form.querySelector('[name=notes]').value      = btn.getAttribute('data-notes') || '';
    }
  });

  // مساعدة صغيرة: عند تغيير النوع، نظّف الدرجات غير الموافقة
  const typeSelect = document.querySelector('#evaluationModal [name=type]');
  const fields = {
    tajweed:      document.querySelector('#evaluationModal [name=tajweed]'),
    memorization: document.querySelector('#evaluationModal [name=memorization]'),
    revision:     document.querySelector('#evaluationModal [name=revision]'),
    attendance:   document.querySelector('#evaluationModal [name=attendance]')
  };
  function toggleByType(){
    const t = typeSelect?.value;
    // تفعيل الحقل المناسب وإلغاء الآخرين (تجميلي فقط)
    Object.entries(fields).forEach(([k,el])=>{
      if(!el) return;
      const isOn = (t===k) || (t==='attendance' && k==='attendance');
      el.closest('.col-md-3')?.classList.toggle('opacity-50', !isOn);
    });
  }
  typeSelect?.addEventListener('change', toggleByType);
  toggleByType();
})();
</script>
@endpush

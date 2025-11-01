@extends('admin.master')
@section('title','التقارير')

@section('css')
<style>
  .filters-bar{background:linear-gradient(180deg,#EAF7EE,#F6FFFA);border:1px solid #e6f3ea;border-radius:14px;padding:14px}
  .nav-status .btn{border-radius:10px}
  .table thead th{background:#1fa24e;color:#fff;border-color:#1fa24e}
  .badge-pending{background:#fff3cd;color:#8a6d3b}
  .badge-approved{background:#d1e7dd;color:#0f5132}
  .badge-rejected{background:#f8d7da;color:#842029}
</style>
@endsection

@section('content')
<div class="container-fluid">

  {{-- تبويبات الحالة المبسطة --}}
  <div class="nav-status d-flex gap-2 mb-3">
    @php $st = $filters['status']; @endphp
    @foreach(['all'=>'الكل','pending'=>'قيد المراجعة','approved'=>'معتمد','rejected'=>'مرفوض'] as $key=>$label)
      <a class="btn btn-{{ $st===$key?'success':'outline-success' }}"
         href="{{ route('admin.reports.index', array_merge(request()->query(), ['status'=>$key, 'page'=>1])) }}">
        {{ $label }}
        <span class="badge bg-light text-dark ms-1">{{ $counts[$key] }}</span>
      </a>
    @endforeach
  </div>

  {{-- الفلاتر: بحث + فترة فقط --}}
  <form id="filtersForm" action="{{ route('admin.reports.index') }}" method="GET" class="filters-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label">بحث</label>
        <input type="text" class="form-control" name="q" value="{{ $filters['q'] }}" placeholder="عنوان أو محتوى التقرير…">
      </div>

      <div class="col-md-3">
        <label class="form-label">الفترة</label>
        <select class="form-control" name="period" id="periodSelect">
          <option value="today"      @selected($filters['period']==='today')>اليوم</option>
          <option value="this_week"  @selected($filters['period']==='this_week')>هذا الأسبوع</option>
          <option value="this_month" @selected($filters['period']==='this_month')>هذا الشهر</option>
          <option value="last_30"    @selected($filters['period']==='last_30')>آخر 30 يومًا</option>
          <option value="custom"     @selected($filters['period']==='custom')>مخصص</option>
        </select>
      </div>

      <div class="col-md-2 custom-dates" style="display: {{ $filters['period']==='custom'?'block':'none' }};">
        <label class="form-label">من</label>
        <input type="date" class="form-control" name="from" value="{{ $filters['from'] }}">
      </div>
      <div class="col-md-2 custom-dates" style="display: {{ $filters['period']==='custom'?'block':'none' }};">
        <label class="form-label">إلى</label>
        <input type="date" class="form-control" name="to" value="{{ $filters['to'] }}">
      </div>

      {{-- احتفظ بالحالة الحالية عند إرسال النموذج --}}
      <input type="hidden" name="status" value="{{ $filters['status'] }}">
    </div>
  </form>

  {{-- الجدول --}}
  @if($reports->count())
    <div class="table-responsive mb-3">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>المرسل</th>
            <th>المركز/المجموعة</th>
            <th>الفترة</th>
            <th>الحالة</th>
            <th>تاريخ الإرسال</th>
            <th class="text-center">إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reports as $r)
            @php
              $roleLabel = $r->teacher_id ? 'معلم' : ($r->supervisor_id ? 'مشرف' : '—');
              $senderName = $r->teacher->name ?? $r->supervisor->name ?? '—';
            @endphp
            <tr>
              <td>{{ $r->id }}</td>
              <td class="fw-semibold">{{ $r->title }}</td>
              <td>
                <span class="badge bg-light text-dark">{{ $senderName }}</span>
                <small class="text-muted d-block">{{ $roleLabel }}</small>
              </td>
              <td>
                <div>{{ $r->center->name ?? '—' }}</div>
                <small class="text-muted">{{ $r->group->name ?? '' }}</small>
              </td>
              <td>
                <small class="text-muted">
                  {{ optional($r->period_start)->format('Y-m-d') ?? '—' }} –
                  {{ optional($r->period_end)->format('Y-m-d') ?? '—' }}
                </small>
              </td>
              <td>
                @if($r->status==='pending')     <span class="badge badge-pending">قيد المراجعة</span>
                @elseif($r->status==='approved') <span class="badge badge-approved">معتمد</span>
                @else                             <span class="badge badge-rejected">مرفوض</span>
                @endif
              </td>
              <td>{{ optional($r->submitted_at)->format('Y-m-d') ?? '—' }}</td>
              <td class="text-center">
                <button class="btn btn-outline-primary btn-sm"
        data-bs-toggle="modal" data-bs-target="#reportModal"
        data-title="{{ e($r->title) }}"
        data-center="{{ e($r->center->name ?? '—') }}"
        data-group="{{ e($r->group->name ?? '—') }}"
        data-sender="{{ e($r->teacher->name ?? $r->supervisor->name ?? '—') }}"
        data-role="{{ e($r->teacher_id ? 'معلم' : ($r->supervisor_id ? 'مشرف' : '—')) }}"
        data-period="{{ e(optional($r->period_start)->format('Y-m-d').' – '.optional($r->period_end)->format('Y-m-d')) }}"
        data-status="{{ e($r->status) }}"
        data-notes="{{ e($r->review_notes ?? '') }}"
        data-body="{{ e(strip_tags($r->body ?? '')) }}">
  <i class="bi bi-eye"></i> عرض
</button>


                @can('update', $r)
                  @if($r->status==='pending')
                    <form action="{{ route('admin.reports.approve',$r) }}" method="POST" class="d-inline">
                      @csrf @method('PATCH')
                      <button class="btn btn-success btn-sm" type="submit"><i class="bi bi-check2-circle"></i> اعتماد</button>
                    </form>
                    <form action="{{ route('admin.reports.reject',$r) }}" method="POST" class="d-inline">
                      @csrf @method('PATCH')
                      <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-x-circle"></i> رفض</button>
                    </form>
                  @endif
                @endcan
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>


      <div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true" dir="rtl">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius:14px">
      <div class="modal-header bg-success bg-opacity-10">
        <h5 class="modal-title fw-bold">عرض التقرير الكامل</h5>
        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <h5 id="rp-title" class="fw-bold mb-2 text-success"></h5>

        <div class="small text-muted mb-3">
          <span id="rp-sender"></span> |
          <span id="rp-role"></span> |
          <span id="rp-center"></span> |
          <span id="rp-group"></span> |
          <span id="rp-period"></span>
        </div>

        <div id="rp-body" class="p-3 bg-light rounded mb-3" style="white-space:pre-wrap"></div>

        <div class="border-top pt-2">
          <b>الحالة:</b> <span id="rp-status" class="ms-1"></span><br>
          <b>ملاحظات المراجعة:</b>
          <div id="rp-notes" class="text-muted small mt-1"></div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">إغلاق</button>
      </div>
    </div>
  </div>
</div>

    </div>

    <div class="d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        عرض {{ $reports->firstItem() }}–{{ $reports->lastItem() }} من {{ $reports->total() }}
      </div>
      {{ $reports->links() }}
    </div>
  @else
    <div class="text-center text-muted py-5">
      لا توجد تقارير مطابقة.
    </div>
  @endif
</div>


@endsection

@section('js')



<script>
(function(){
  // إظهار/إخفاء التواريخ عند اختيار "مخصص" + إرسال فوري
  const form = document.getElementById('filtersForm');
  const periodSelect = document.getElementById('periodSelect');
  const dateBlocks = document.querySelectorAll('.custom-dates');
  function toggleCustomDates(){
    const isCustom = periodSelect?.value === 'custom';
    dateBlocks.forEach(el => el.style.display = isCustom ? 'block' : 'none');
  }
  function submitForm(){ form?.requestSubmit(); }
  periodSelect?.addEventListener('change', ()=>{ toggleCustomDates(); submitForm(); });
  toggleCustomDates();
  ['from','to'].forEach(n=>{
    const el = form?.querySelector(`input[name="${n}"]`);
    el?.addEventListener('change', submitForm);
  });

  // بحث فوري (debounce)
  const qInput = form?.querySelector('input[name="q"]');
  let t;
  qInput?.addEventListener('input', ()=>{
    clearTimeout(t);
    t = setTimeout(submitForm, 400);
  });

  // تعبئة المودال (مستمع واحد فقط)
  const modalEl = document.getElementById('reportModal');
  modalEl?.addEventListener('show.bs.modal', e=>{
    const btn = e.relatedTarget;
    const get = name => btn?.dataset?.[name] ?? '—';

    document.getElementById('rp-title').textContent  = get('title');
    document.getElementById('rp-sender').textContent = 'المرسل: ' + get('sender');
    document.getElementById('rp-role').textContent   = '(' + get('role') + ')';
    document.getElementById('rp-center').textContent = 'المركز: ' + get('center');
    document.getElementById('rp-group').textContent  = 'المجموعة: ' + get('group');
    document.getElementById('rp-period').textContent = 'الفترة: ' + get('period');

    // النص الكامل — أمان: استخدم textContent (مش innerHTML)
    document.getElementById('rp-body').textContent   = get('body');
    document.getElementById('rp-notes').textContent  = get('notes') || '—';

    const status = get('status');
    const badgeHtml = {
      pending:  '<span class="badge bg-warning text-dark">قيد المراجعة</span>',
      approved: '<span class="badge bg-success">معتمد</span>',
      rejected: '<span class="badge bg-danger">مرفوض</span>'
    }[status] || '—';
    document.getElementById('rp-status').innerHTML = badgeHtml;
  });
})();
</script>
<script>
// إظهار/إخفاء التواريخ عند اختيار "مخصص"
const periodSelect = document.getElementById('periodSelect');
const dateBlocks = document.querySelectorAll('.custom-dates');
function toggleCustomDates(){
  const isCustom = periodSelect.value === 'custom';
  dateBlocks.forEach(el => el.style.display = isCustom ? 'block' : 'none');
}
periodSelect?.addEventListener('change', ()=>{
  toggleCustomDates();
  submitForm(); // تغيّر الفترة = تحديث فوري
});
toggleCustomDates();

// بحث فوري (debounce)
const form = document.getElementById('filtersForm');
const qInput = form?.querySelector('input[name="q"]');
let t;
function submitForm(){ form?.requestSubmit(); }
qInput?.addEventListener('input', ()=>{
  clearTimeout(t);
  t = setTimeout(submitForm, 400); // 400ms
});

// عند تغيير التواريخ في "مخصص" أرسل مباشرة
['from','to'].forEach(n=>{
  const el = form?.querySelector(`input[name="${n}"]`);
  el?.addEventListener('change', submitForm);
});

// تحضير المودال
document.getElementById('reportModal')?.addEventListener('show.bs.modal', e=>{
  const btn = e.relatedTarget;
  document.getElementById('rp-title').textContent = btn?.dataset?.title || '';
  document.getElementById('rp-body').textContent  = btn?.dataset?.body  || '';
});
</script>
@endsection

@extends('admin.master')
@section('title','التقارير')

@push('styles')
<style>
  .filters-bar{
    background: linear-gradient(180deg,#EAF7EE,#F6FFFA);
    border:1px solid #e6f3ea;border-radius:14px;padding:14px;
  }
  .filters-bar .form-select,.filters-bar .form-control{border-radius:10px}
  .nav-tabs .nav-link{
    color:#1b4332;background:#d8f3dc;border:none;border-radius:10px 10px 0 0;
    margin:0 .35rem;padding:.55rem 1rem;font-weight:600;transition:all .25s ease;
  }
  .nav-tabs .nav-link:hover{background:#52b788;color:#fff;transform:translateY(-2px);
    box-shadow:0 4px 8px rgba(0,0,0,.12)}
  .nav-tabs .nav-link.active{background:#40916c;color:#fff;
    box-shadow:0 6px 10px rgba(0,0,0,.15)}
  .table thead th{background:#1fa24e;color:#fff;border-color:#1fa24e}
  .table tbody tr:hover{background:linear-gradient(90deg,#f1fff6,#ecfbf2)}
  .badge-pending{background:#fff3cd;color:#8a6d3b}
  .badge-approved{background:#d1e7dd;color:#0f5132}
  .badge-rejected{background:#f8d7da;color:#842029}
  .empty-state{padding:4rem 1rem;text-align:center;color:#6c757d}
</style>
@endpush

@section('content')
<div class="container-fluid">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h3 mb-0">التقارير</h1>
    <div class="d-flex gap-2">
      <a href="#" class="btn btn-outline-success">
        <i class="bi bi-file-earmark-spreadsheet"></i> تصدير Excel
      </a>
      <a href="#" class="btn btn-success">
        <i class="bi bi-file-earmark-pdf"></i> تصدير PDF
      </a>
    </div>
  </div>

  {{-- فلاتر --}}
  <form action="#" method="GET" class="filters-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label">نوع المرسل</label>
        <select class="form-select" name="sender_role">
          <option value="">الكل</option>
          <option value="supervisor">مشرف مركز</option>
          <option value="teacher">معلم</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">المركز</label>
        <select class="form-select" name="center_id">
          <option value="">الكل</option>
          {{-- ضع المراكز لاحقًا --}}
          <option>مركز النور</option>
          <option>مركز الفلاح</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">الحالة</label>
        <select class="form-select" name="status">
          <option value="">الكل</option>
          <option value="pending">قيد المراجعة</option>
          <option value="approved">معتمد</option>
          <option value="rejected">مرفوض</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">من تاريخ</label>
        <input type="date" class="form-control" name="from">
      </div>
      <div class="col-md-2">
        <label class="form-label">إلى تاريخ</label>
        <input type="date" class="form-control" name="to">
      </div>
      <div class="col-12 col-md-2 mt-2 mt-md-0">
        <button class="btn btn-success w-100" type="button">
          <i class="bi bi-funnel"></i> تطبيق
        </button>
      </div>
    </div>
  </form>

  {{-- تبويبات (قالب فقط) --}}
  <ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link active" href="#">الكل</a></li>
    <li class="nav-item"><a class="nav-link" href="#">تقارير المشرفين</a></li>
    <li class="nav-item"><a class="nav-link" href="#">تقارير المعلمين</a></li>
    <li class="nav-item"><a class="nav-link" href="#">قيد المراجعة</a></li>
  </ul>

  {{-- جدول --}}
  @php
    // بيانات تجريبية فقط في حال لم تمرر $reports
    $sample = [
      ['id'=>101,'title'=>'تقرير أسبوعي - المجموعة أ','sender'=>'محمود عطية','role'=>'مشرف','center'=>'مركز النور','group'=>'أ','type'=>'weekly','status'=>'pending','date'=>'2025-10-05'],
      ['id'=>102,'title'=>'حالة طالب - أحمد س.','sender'=>'أ. خالد','role'=>'معلم','center'=>'مركز الفلاح','group'=>'ب','type'=>'incident','status'=>'approved','date'=>'2025-10-04'],
      ['id'=>103,'title'=>'خطة شهرية','sender'=>'م. سامي','role'=>'مشرف','center'=>'مركز النور','group'=>'—','type'=>'monthly','status'=>'rejected','date'=>'2025-10-03'],
    ];
    $rows = isset($reports) ? $reports : collect($sample);
  @endphp

  @if($rows->count())
    <div class="table-responsive mb-4">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>المرسل</th>
            <th>المركز/المجموعة</th>
            <th>النوع</th>
            <th>الحالة</th>
            <th>التاريخ</th>
            <th class="text-center">إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rows as $r)
            <tr>
              <td>{{ $r['id'] ?? $r->id }}</td>
              <td class="fw-semibold">{{ $r['title'] ?? $r->title }}</td>
              <td>
                <span class="badge bg-light text-dark">{{ $r['sender'] ?? ($r->sender->name ?? '—') }}</span>
                <small class="text-muted d-block">{{ ($r['role'] ?? $r->sender_role) === 'supervisor' ? 'مشرف' : 'معلم' }}</small>
              </td>
              <td>
                <div>{{ $r['center'] ?? ($r->center->name ?? '—') }}</div>
                <small class="text-muted">{{ $r['group'] ?? ($r->group->name ?? '') }}</small>
              </td>
              <td><span class="badge bg-light text-dark">{{ ucfirst($r['type'] ?? $r->type ?? '—') }}</span></td>
              <td>
                @php $st = $r['status'] ?? $r->status ?? 'pending'; @endphp
                @if($st=='pending')    <span class="badge badge-pending">قيد المراجعة</span>
                @elseif($st=='approved')<span class="badge badge-approved">معتمد</span>
                @else                   <span class="badge badge-rejected">مرفوض</span>
                @endif
              </td>
              <td>{{ $r['date'] ?? optional($r->submitted_at)->format('Y-m-d') }}</td>
              <td class="text-center">
                <button class="btn btn-outline-primary btn-sm"
                        data-bs-toggle="modal" data-bs-target="#reportModal"
                        data-title="{{ $r['title'] ?? $r->title ?? '' }}"
                        data-body="{{ Str::limit($r['body'] ?? ($r->body ?? ''), 600) }}"
                        data-attachments='[]'>
                  <i class="bi bi-eye"></i> عرض
                </button>

                @if(($r['status'] ?? $r->status ?? 'pending')=='pending')
                  <button class="btn btn-success btn-sm" type="button"><i class="bi bi-check2-circle"></i> اعتماد</button>
                  <button class="btn btn-outline-danger btn-sm" type="button"><i class="bi bi-x-circle"></i> رفض</button>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="empty-state">
      <i class="bi bi-inboxes" style="font-size:48px"></i>
      <div class="mt-2">لا توجد تقارير حاليًا.</div>
    </div>
  @endif
</div>

{{-- Modal --}}
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true" dir="rtl">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px">
      <div class="modal-header">
        <h5 class="modal-title">عرض التقرير</h5>
        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h6 id="rp-title" class="fw-bold mb-2"></h6>
        <p id="rp-body" class="mb-3"></p>
        <div id="rp-attachments" class="d-flex flex-wrap gap-2"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">إغلاق</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('reportModal')?.addEventListener('show.bs.modal', e=>{
  const btn = e.relatedTarget;
  document.getElementById('rp-title').textContent = btn?.dataset?.title || '';
  document.getElementById('rp-body').textContent  = btn?.dataset?.body  || '';
  const box = document.getElementById('rp-attachments');
  box.innerHTML = '';
  try{
    const files = JSON.parse(btn.dataset.attachments||'[]');
    if(files.length){
      files.forEach(f=>{
        const a = document.createElement('a');
        a.href = f.url || '#'; a.target = '_blank';
        a.className = 'btn btn-sm btn-outline-success';
        a.innerHTML = '<i class="bi bi-paperclip"></i> '+(f.name||'مرفق');
        box.appendChild(a);
      });
    }else{
      box.innerHTML = '<span class="text-muted">لا توجد مرفقات.</span>';
    }
  }catch{ box.innerHTML = '<span class="text-muted">لا توجد مرفقات.</span>'; }
});
</script>
@endpush

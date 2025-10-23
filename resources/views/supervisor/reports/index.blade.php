@extends('supervisor.master')
@section('title','التقارير')

@push('styles')
<style>
  .filters-bar{background:linear-gradient(180deg,#EAF7EE,#F6FFFA);border:1px solid #e6f3ea;border-radius:14px;padding:14px}
  .filters-bar .form-select,.filters-bar .form-control{border-radius:10px}
  .table thead th{background:#1fa24e;color:#fff;border-color:#1fa24e}
  .table tbody tr:hover{background:linear-gradient(90deg,#f1fff6,#ecfbf2)}
  .badge-pending{background:#fff3cd;color:#8a6d3b}
  .badge-approved{background:#d1e7dd;color:#0f5132}
  .badge-rejected{background:#f8d7da;color:#842029}
  .empty-state{padding:4rem 1rem;text-align:center;color:#6c757d}



</style>
@endpush

@section('content')


   @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">تحقّق من الأخطاء التالية:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<div class="container-fluid">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h3 mb-0">التقارير</h1>
    <div class="d-flex gap-2">
      <a href="#" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> تصدير Excel</a>
      <a href="#" class="btn btn-success mr-2"><i class="bi bi-file-earmark-pdf"></i> تصدير PDF</a>
    </div>
  </div>

  {{-- فلاتر --}}
  <form action="{{ route('supervisor.reports.index') }}" method="GET" class="filters-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-2">
        <label class="form-label">الحالة</label>
        <select class="form-control" name="status">
          <option value="">الكل</option>
          <option value="pending"  @selected(request('status')==='pending')>قيد المراجعة</option>
          <option value="approved" @selected(request('status')==='approved')>معتمد</option>
          <option value="rejected" @selected(request('status')==='rejected')>مرفوض</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">من تاريخ</label>
        <input type="date" class="form-control" name="from" value="{{ request('from') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">إلى تاريخ</label>
        <input type="date" class="form-control" name="to" value="{{ request('to') }}">
      </div>
      <div class="col-md-2">
        <button class="btn btn-success w-100 mt-2" type="submit">
          <i class="bi bi-funnel"></i> تطبيق
        </button>
      </div>
    </div>
  </form>

  @if($reports->count())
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
          @foreach($reports as $r)
            <tr>
              <td>{{ $r->id }}</td>
              <td class="fw-semibold">{{ $r->title }}</td>
              <td>
                <span class="badge bg-light text-dark">{{ $r->teacher->name ?? '—' }}</span>
                <small class="text-muted d-block">معلم</small>
              </td>
              <td>
                <div>{{ $r->center->name ?? '—' }}</div>
                <small class="text-muted">{{ $r->group->name ?? '' }}</small>
              </td>
              <td><span class="badge bg-light text-dark">{{ strtoupper($r->type) }}</span></td>
              <td>
                @if($r->status=='pending')
                  <span class="badge badge-pending">قيد المراجعة</span>
                @elseif($r->status=='approved')
                  <span class="badge badge-approved">معتمد</span>
                @else
                  <span class="badge badge-rejected">مرفوض</span>
                @endif
              </td>
              <td>{{ optional($r->submitted_at)->format('Y-m-d') }}</td>
              <td class="text-center">
                <a class="btn btn-outline-primary btn-sm" href="{{ route('supervisor.reports.show',$r) }}"><i class="bi bi-eye"></i> عرض</a>

                @if($r->status=='pending')
                  <form action="{{ route('supervisor.reports.approve',$r) }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-success btn-sm" type="submit"><i class="bi bi-check2-circle"></i> اعتماد</button>
                  </form>

                  <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{$r->id}}">
                    <i class="bi bi-x-circle"></i> رفض
                  </button>



                  {{-- مودال رفض بسيط --}}
                  <div class="modal fade" id="rejectModal{{$r->id}}" tabindex="-1" aria-hidden="true" dir="rtl">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <form method="POST" action="{{ route('supervisor.reports.reject',$r) }}">
                          @csrf
                          <div class="modal-header">
                            <h5 class="modal-title">رفض التقرير #{{ $r->id }}</h5>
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
@endsection

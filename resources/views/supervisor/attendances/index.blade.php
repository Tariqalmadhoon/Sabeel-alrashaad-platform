@extends('supervisor.master')

@section('title', 'سجلات الحضور')

@section('content')
<style>
  :root { --primary-color:#059669; --primary-dark:#059669; --shadow-lg:0 10px 25px rgba(0,0,0,.1);}
  body{font-family:'Tajawal',sans-serif;background:#f5f7fa}
  .card{border:none;border-radius:16px;box-shadow:var(--shadow-lg);background:#fff}
  .page-title{font-size:2rem;font-weight:900;color:var(--primary-dark);margin-bottom:1rem;text-align:center}
  .toolbar{display:flex;flex-wrap:wrap;gap:.75rem;align-items:end;justify-content:space-between;margin-bottom:1rem}
  .filters{display:grid;grid-template-columns:repeat(6,minmax(140px,1fr));gap:.5rem;width:100%}
  .filters .form-control,.filters .form-select{font-size:.95rem}
  .status-tabs{display:flex;gap:.5rem;flex-wrap:wrap}
  .status-tabs a{padding:.45rem .8rem;border-radius:999px;font-weight:700;border:1px solid #e5e7eb;text-decoration:none;color:#111}
  .status-tabs a.active{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
  .status-tabs i,
  .quick-actions i{margin-left:.35rem;color:var(--primary-dark)}
  .quick-actions{display:flex;gap:.5rem;align-items:center}
  .table thead th{background:linear-gradient(135deg,var(--primary-color),var(--primary-dark));color:#fff}
  .btn-success{background-color:#059669;border-color:#059669}
  .badge{font-size:.85rem}
  .filters .btn{white-space:nowrap}
  @media (max-width:1200px){ .filters{grid-template-columns:repeat(3,1fr);} }
  @media (max-width:768px){ .filters{grid-template-columns:repeat(2,1fr);} }
</style>

<div class="container py-4" dir="rtl">

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <h3 class="page-title">سجلات الحضور</h3>

  <div class="toolbar">
    <div class="status-tabs">
      @php
        $st = request('status','all');
        $statusLink = function($v) {
          return request()->fullUrlWithQuery(['status'=>$v ?: null, 'page'=>null]);
        };
      @endphp
      <a href="{{ $statusLink('all') }}" class="{{ $st==='all'?'active':'' }}"><i class="fas fa-layer-group"></i>الكل</a>
      <a href="{{ $statusLink('present') }}" class="{{ $st==='present'?'active':'' }}"><i class="fas fa-check-circle"></i>حاضر</a>
      <a href="{{ $statusLink('absent') }}" class="{{ $st==='absent'?'active':'' }}"><i class="fas fa-times-circle"></i>غائب</a>
      <a href="{{ $statusLink('late') }}" class="{{ $st==='late'?'active':'' }}"><i class="fas fa-clock"></i>متأخر</a>
      <a href="{{ $statusLink('excused') }}" class="{{ $st==='excused'?'active':'' }}"><i class="fas fa-user-check"></i>بعذر</a>
    </div>

    <div class="quick-actions">
      <a href="{{ route('supervisor.attendances.create') }}" class="btn btn-success"><i class="fas fa-plus-circle"></i> 
        إضافة حضور
      </a>
    </div>
  </div>

  {{-- فورم الفلاتر --}}
  <div class="card mb-3">
    <div class="card-body">
      <form method="get" class="filters align-items-end">
        <div>
          <label class="form-label">من تاريخ</label>
          <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div>
          <label class="form-label">إلى تاريخ</label>
          <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>
        <div>
          <label class="form-label">المركز</label>
          <select name="center_id" class="form-control">
            <option value="">الكل</option>
            @foreach($centers as $id=>$name)
              <option value="{{ $id }}" @selected(request('center_id')==$id)>{{ $name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">المجموعة</label>
          <select name="group_id" class="form-control">
            <option value="">الكل</option>
            @foreach($groups as $id=>$name)
              <option value="{{ $id }}" @selected(request('group_id')==$id)>{{ $name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">الطالب</label>
          <select name="student_id" class="form-control">
            <option value="">الكل</option>
            @foreach($students as $id=>$name)
              <option value="{{ $id }}" @selected(request('student_id')==$id)>{{ $name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">بحث في الملاحظات</label>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="اكتب كلمة مفتاحية...">
        </div>

        <div class="d-flex gap-2" style="grid-column: 1 / -1; justify-content:flex-end">
          <a href="{{ route('supervisor.attendances.index') }}" class="btn btn-outline-secondary">مسح الفلاتر</a>
          <button class="btn btn-primary mr-2" >تطبيق</button>
        </div>
      </form>
    </div>
  </div>

  @if($attendances->count() === 0)
    <div class="alert alert-info mb-0">لا توجد سجلات حضور مطابقة للفلاتر.</div>
  @else
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr class="text-nowrap">
            <th>التاريخ</th>
            <th>المركز</th>
            <th>المجموعة</th>
            <th>الطالب</th>
            <th>الحالة</th>
            <th>ملاحظات</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($attendances as $a)
            <tr>
              <td>{{ \Illuminate\Support\Carbon::parse($a->date)->format('Y-m-d') }}</td>
              <td>{{ optional($a->group->center)->name }}</td>
              <td>{{ optional($a->group)->name }}</td>
              <td>{{ optional($a->student)->name }}</td>
              <td style="color: white">
                @php
                  $labels = ['present'=>'حاضر','absent'=>'غائب','late'=>'متأخر','excused'=>'بعذر'];
                  $colors = ['present'=>'success','absent'=>'danger','late'=>'warning','excused'=>'secondary'];
                @endphp
                <span class="badge bg-{{ $colors[$a->status] ?? 'light' }}">
                  {{ $labels[$a->status] ?? $a->status }}
                </span>
              </td>
              <td class="text-break" style="max-width: 380px;">
                {{ $a->notes }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div>
      {{ $attendances->links() }}
    </div>
  @endif

</div>
@endsection

@extends('supervisor.master')
@section('title', 'حصص الأونلاين')

@section('content')
<style>
  :root { --green:#059669; --dark:#059669; }
  .filters {display:grid;grid-template-columns:repeat(4,minmax(180px,1fr));gap:.5rem;margin-bottom:1rem;}
  .status-tabs a{padding:.45rem .8rem;border:1px solid #ccc;border-radius:999px;text-decoration:none;font-weight:600;color:#111}
  .status-tabs a.active{background:var(--green);color:#fff;border-color:var(--green)}
  .badge{font-size:.85rem}
  @media(max-width:768px){.filters{grid-template-columns:repeat(2,1fr);}}
</style>

<h4 class="mb-3 fw-bold text-success"> حصص الأونلاين</h4>

{{-- تبويبات الحالات --}}
<div class="status-tabs d-flex gap-2 flex-wrap mb-3" >
  @php $st=request('status',''); $make=fn($v)=>request()->fullUrlWithQuery(['status'=>$v?:null,'page'=>null]); @endphp
  <a href="{{ $make('') }}" class="{{ $st==''?'active':'' }}">الكل</a>
  <a href="{{ $make('live') }}" class="{{ $st=='live'?'active':'' }}">جارية</a>
  <a href="{{ $make('upcoming') }}" class="{{ $st=='upcoming'?'active':'' }}">قادمة</a>
  <a href="{{ $make('ended') }}" class="{{ $st=='ended'?'active':'' }}">منتهية</a>
</div>

{{-- فلاتر البحث --}}
<form method="get" class="filters" dir="rtl">
  <div>
    <label class="form-label">بحث (عنوان/معلم)</label>
    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث...">
  </div>
  <div>
    <label class="form-label">من تاريخ</label>
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
  </div>
  <div>
    <label class="form-label">إلى تاريخ</label>
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
  </div>
  <div class="d-flex align-items-end gap-2">
    <a href="#" class="btn btn-outline-secondary ml-2">مسح</a>
    <button class="btn btn-success">تطبيق</button>
  </div>
</form>

@if ($sessions->isEmpty())
  <div class="alert alert-info">لا توجد جلسات مطابقة للفلاتر.</div>
@else
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>المعلم</th>
          <th>عنوان الحصة</th>
          <th>تاريخ البداية</th>
          <th>المدة (د)</th>
          <th>الحالة</th>
          <th>الرابط</th>
        </tr>
      </thead>
      <tbody>
        @php $now = \Illuminate\Support\Carbon::now(); @endphp
        @foreach ($sessions as $s)
          @php
            $start = \Illuminate\Support\Carbon::parse($s->start_time);
            $end   = (clone $start)->addMinutes($s->duration ?? 0);
            $isLive = $start->lte($now) && $end->gt($now);
            $isUpcoming = $start->gt($now);
            $badgeClass = $isLive ? 'bg-success' : ($isUpcoming ? 'bg-info' : 'bg-secondary');
            $statusText = $isLive ? 'جارية' : ($isUpcoming ? 'قادمة' : 'منتهية');
          @endphp
          <tr>
            <td>{{ $loop->iteration + ($sessions->firstItem() - 1) }}</td>
            <td>{{ $s->teacher->name ?? '—' }}</td>
            <td>{{ $s->title }}</td>
            <td>{{ $start->format('Y-m-d H:i') }}</td>
            <td>{{ $s->duration ?? '—' }}</td>
            <td style="color: white;"><span class="badge {{ $badgeClass }}">{{ $statusText }}</span></td>
            <td>
              @if($s->meeting_url)
                <a href="{{ $s->meeting_url }}" target="_blank" class="btn btn-sm btn-outline-primary">فتح</a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div>{{ $sessions->links() }}</div>
@endif
@endsection

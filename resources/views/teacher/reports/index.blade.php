@extends('teacher.master')
@section('title','تقاريري')

@section('content')
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>تقاريري</h3>
    <a href="{{ route('teacher.reports.create') }}" class="btn btn-success">إضافة تقرير</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table">
      <thead><tr>
        <th>#</th><th>العنوان</th><th>النوع</th><th>الحالة</th><th>الفترة</th><th>أُرسل</th><th></th>
      </tr></thead>
      <tbody>
        @forelse($reports as $r)
          <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ strtoupper($r->type) }}</td>
            <td>
              @if($r->status=='pending')  <span class="badge bg-warning">قيد المراجعة</span>
              @elseif($r->status=='approved')<span class="badge bg-success">معتمد</span>
              @else                       <span class="badge bg-danger">مرفوض</span>
              @endif
            </td>
            <td>{{ optional($r->period_start)->format('Y-m-d') }} → {{ optional($r->period_end)->format('Y-m-d') }}</td>
            <td>{{ optional($r->submitted_at)->diffForHumans() }}</td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.reports.show',$r) }}">عرض</a></td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">لا توجد تقارير بعد.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $reports->links() }}
</div>
@endsection

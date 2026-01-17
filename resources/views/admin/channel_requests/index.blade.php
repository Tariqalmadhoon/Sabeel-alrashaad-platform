@extends('admin.master')
@section('title','طلبات القنوات')

@section('content')
<div class="card shadow-sm">
  <div class="card-header text-white" style="background-color: #26b45a">طلبات القنوات</div>

  <div class="card-body">
    {{-- ✅ نغلف الجدول بـ div ريسبونسيف --}}
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>المعلم</th>
            <th>النوع</th>
            <th>المجموعة / القناة</th>
            <th>الحالة</th>
            <th>تاريخ</th>
            <th>إجراء</th>
          </tr>
        </thead>
        <tbody>
          @foreach($requests as $r)
            <tr>
              <td>{{ $r->id }}</td>
              <td>{{ $r->teacher?->name }}</td>
              <td>{{ $r->type === 'create_group_channel' ? 'إنشاء قناة' : 'دمج في قناة' }}</td>
              <td>
                @if($r->group)
                  مجموعة {{ $r->group->name }}
                @endif
                @if($r->conversation)
                  / قناة: {{ $r->conversation->title ?? ('#'.$r->conversation->id) }}
                @endif
              </td>
              <td>
                <span style="color: #fff" class="badge
                  @if($r->status==='pending') bg-warning text-dark
                  @elseif($r->status==='approved') bg-success
                  @else bg-danger
                  @endif">
                  {{ $r->status }}
                </span>
              </td>
              <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
              <td>
                <a class="btn btn-outline-success btn-sm" href="{{ route('admin.channel_requests.show',$r->id) }}">
                  عرض
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- ✅ ترقيم الصفحات --}}
    <div class="d-flex justify-content-center mt-3">
      {{ $requests->links() }}
    </div>
  </div>
</div>

{{-- ✅ تحسين عرض الموبايل ببعض CSS --}}
@push('styles')
<style>
  @media (max-width: 768px) {
    table.table thead {
      display: none;
    }
    table.table tbody tr {
      display: block;
      margin-bottom: 1rem;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: .5rem;
      background-color: #fff;
    }
    table.table tbody td {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: .4rem .8rem;
      border: none !important;
    }
    table.table tbody td::before {
      content: attr(data-label);
      font-weight: 600;
      color: #26b45a;
    }
  }
</style>
@endpush
@endsection

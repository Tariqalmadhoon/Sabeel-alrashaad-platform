@extends('teacher.master')
@section('title','تمارين المعلم')

@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>تماريني</h4>
    <a href="{{ route('teacher.drills.create') }}" class="btn btn-success" style="background: var(--teacher-green-gradient);">إنشاء تمرين</a>
  </div>

  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

  <div class="row">
    @forelse($drills as $drill)
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">{{ $drill->title }}</h5>
            <p class="text-muted mb-1">النوع: {{ $drill->type }}</p>
            <p class="text-muted mb-1">المدة: {{ $drill->duration_seconds }} ث</p>
            <p class="text-muted">العناصر: {{ $drill->items_count }}</p>
            <a href="{{ route('teacher.drills.attempts.index',$drill) }}" class="btn btn-outline-primary btn-sm">
              محاولات الطلاب
            </a>
          </div>
        </div>
      </div>
    @empty
      <p>لا يوجد تمارين بعد.</p>
    @endforelse
  </div>

{{ $drills->links('pagination::bootstrap-5') }}

</div>
@endsection

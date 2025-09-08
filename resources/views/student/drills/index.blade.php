@extends('student.master')
@section('title','تمارين قصيرة')

@section('content')
<div class="container mt-4">
  <h4 class="mb-3">تمارين قصيرة</h4>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="row">
    @forelse($drills as $d)
      @php
        // جيب آخر محاولة للطالب الحالي (لو موجودة)
        $lastAttempt = $d->attempts()
                         ->where('student_id', auth()->id())
                         ->latest()
                         ->first();
      @endphp

      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">{{ $d->title }}</h5>
            <div class="text-muted">
              المدة: {{ $d->duration_seconds }} ث — النوع: {{ $d->type }}
            </div>

            @if($lastAttempt)
              <span class="badge bg-success mt-3">تم التسليم</span>
              <div class="mt-2">
                <a href="{{ route('student.drills.attempt.show',$lastAttempt) }}"
                   class="btn btn-outline-secondary btn-sm">
                  عرض المحاولة
                </a>
              </div>
            @else
              <a href="{{ route('student.drills.start',$d) }}"
                 class="btn btn-primary btn-sm mt-3">
                ابدأ الآن
              </a>
            @endif

          </div>
        </div>
      </div>
    @empty
      <p>لا توجد تمارين متاحة حالياً.</p>
    @endforelse
  </div>

{{ $drills->links('pagination::bootstrap-5') }}
</div>
@endsection

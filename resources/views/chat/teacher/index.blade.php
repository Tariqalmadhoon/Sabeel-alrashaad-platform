@extends('teacher.master') {{-- غيّر حسب كل لوحة --}}
@section('title','المحادثات')

@section('content')
<div class="card">
  <div class="card-header">قنواتي</div>
  <ul class="list-group list-group-flush">
@forelse($convs->whereIn('type', ['group', 'center']) as $c)
      @php $last = $c->messages->first(); @endphp
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-semibold">{{ $c->title ?? "قناة #$c->id" }}</div>
          <small class="text-muted">
{{ optional(optional($last)->user)->name ?? 'مستخدم مجهول' }}: {{ \Illuminate\Support\Str::limit(optional($last)->body, 50) }}
          </small>
        </div>
        <a class="btn btn-sm btn-success"
           href="{{ route(explode('.',Route::currentRouteName())[0].'.chat.show',$c) }}">فتح</a>
      </li>
    @empty
      <li class="list-group-item text-muted">لا توجد محادثات.</li>
    @endforelse
  </ul>
</div>
@endsection

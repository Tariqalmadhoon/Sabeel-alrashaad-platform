@extends('teacher.master') {{-- غيّر --}}
@section('title', $conversation->title ?? "المحادثة #$conversation->id")

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <span>{{ $conversation->title ?? "المحادثة #$conversation->id" }}</span>
    <small class="text-muted">مباشر</small>
  </div>

  <div id="messages" class="card-body" style="height:420px;overflow:auto;">
    @foreach($conversation->messages()->latest()->take(80)->get()->reverse() as $m)
      <div class="mb-3 {{ $m->user_id===auth()->id() ? 'text-end' : '' }}">
        <div class="fw-semibold">{{ $m->user->name }}</div>
        <div>{{ $m->body }}</div>
        <small class="text-muted">{{ $m->created_at->diffForHumans() }}</small>
      </div>
    @endforeach
  </div>

  <div class="card-footer">
    <form method="post" action="{{ route(explode('.',Route::currentRouteName())[0].'.chat.messages.store',$conversation) }}" enctype="multipart/form-data">
      @csrf
      <div class="row g-2">
        <div class="col"><input name="body" class="form-control" placeholder="اكتب رسالتك..." required></div>
        <div class="col-auto"><input type="file" name="attachment" class="form-control"></div>
        <div class="col-auto"><button class="btn btn-success">إرسال</button></div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('js')
<script type="module">
const convId = {{ $conversation->id }};
window.Echo.private(`conversation.${convId}`)
  .listen('.message.sent', (e) => {   // لاحظ النقطة
    const box = document.getElementById('messages');
    const div = document.createElement('div');
    div.className = 'mb-3';
    div.innerHTML = `
      <div class="fw-semibold">${e.user.name}</div>
      <div>${e.body ?? ''}</div>
      <small class="text-muted">الآن</small>`;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
  });

// اختياري: تشخيص الاشتراك
window.Echo.private(`conversation.${convId}`)
  .subscribed(()=>console.log('subscribed OK'))
  .error(err=>console.error('channel error', err));
</script>
@endpush

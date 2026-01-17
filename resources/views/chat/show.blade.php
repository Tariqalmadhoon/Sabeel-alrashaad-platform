@extends('student.master')
@section('title', $conversation->title ?? "المحادثة #$conversation->id")

@section('content')
<div class="chat-container">
  <!-- Chat Header -->
  <div class="chat-header">
    <div class="user-info">
      <div class="avatar-wrapper">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($conversation->title) }}&background=random" alt="User" class="avatar">
        <span class="status-dot online"></span>
      </div>
      <div class="details">
        <h3>{{ $conversation->title ?? "المحادثة #$conversation->id" }}</h3>
        <span class="status-text">نشط الآن</span>
      </div>
    </div>
    <div class="actions">
      <button class="btn-icon"><i class="fas fa-phone"></i></button>
      <button class="btn-icon"><i class="fas fa-video"></i></button>
      <button class="btn-icon"><i class="fas fa-ellipsis-v"></i></button>
    </div>
  </div>

  <!-- Messages Area -->
  <div id="messages" class="chat-messages">
    @foreach($conversation->messages()->latest()->take(80)->get()->reverse() as $m)
      @php
        $isMe = $m->user_id === auth()->id();
      @endphp
      <div class="message-wrapper {{ $isMe ? 'me' : 'other' }}" data-aos="fade-up">
        @if(!$isMe)
          <img src="https://ui-avatars.com/api/?name={{ urlencode($m->user->name) }}&size=32&background=random" class="msg-avatar" alt="{{ $m->user->name }}">
        @endif
        <div class="message-bubble">
          @if(!$isMe)
            <div class="sender-name">{{ $m->user->name }}</div>
          @endif
          
          @if($m->attachment)
             <div class="msg-attachment">
                 <img src="{{ asset('storage/'.$m->attachment) }}" alt="Attachment" onclick="viewImage(this.src)">
             </div>
          @endif

          <div class="msg-text">{{ $m->body }}</div>
          <span class="msg-time">{{ $m->created_at->format('h:i A') }}</span>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Input Area -->
  <div class="chat-footer">
    <form method="post" action="{{ route(explode('.',Route::currentRouteName())[0].'.chat.messages.store',$conversation) }}" enctype="multipart/form-data" class="chat-form">
      @csrf
      <button type="button" class="btn-attach" onclick="document.getElementById('fileInput').click()">
        <i class="fas fa-paperclip"></i>
      </button>
      <input type="file" name="attachment" id="fileInput" hidden onchange="previewFile()">
      
      <input name="body" class="chat-input" placeholder="اكتب رسالتك..." required autocomplete="off">
      
      <button class="btn-send">
        <i class="fas fa-paper-plane"></i>
      </button>
    </form>
  </div>
</div>

<!-- Image Modal -->
<div id="imgModal" class="img-modal" onclick="this.style.display='none'">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
</div>
@endsection

@push('js')
<script>
const convId = {{ $conversation->id }};
const markReadUrl = '{{ route(explode(".",Route::currentRouteName())[0].".chat.messages.read",$conversation) }}';

// Auto-scroll to bottom
const box = document.getElementById('messages');
box.scrollTop = box.scrollHeight;

window.Echo.private(`conversation.${convId}`)
  .listen('message.sent', (e) => {
    const isMe = e.user.id === {{ auth()->id() }};
    const div = document.createElement('div');
    div.className = `message-wrapper ${isMe ? 'me' : 'other'}`;
    div.innerHTML = `
        ${!isMe ? `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(e.user.name)}&size=32&background=random" class="msg-avatar">` : ''}
        <div class="message-bubble">
            ${!isMe ? `<div class="sender-name">${e.user.name}</div>` : ''}
            <div class="msg-text">${e.body ?? ''}</div>
            <span class="msg-time">الآن</span>
        </div>
    `;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
  });

// Mark as read
fetch(markReadUrl, { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'} });

// Image View
function viewImage(src) {
    const modal = document.getElementById('imgModal');
    const modalImg = document.getElementById("img01");
    modal.style.display = "block";
    modalImg.src = src;
}

function previewFile() {
    // Optional: Add logic to show selected file name or preview
}
</script>
@endpush

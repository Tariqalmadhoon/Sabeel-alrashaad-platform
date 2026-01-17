@extends('supervisor.master')
@section('title', $conversation->title ?? "المحادثة #$conversation->id")

@section('css')
<style>
    /* Modern Chat Design */
    .chat-container {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 140px); /* Adjust based on header/footer */
        background: #f0f2f5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Header */
    .chat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 25px;
        background: #ffffff;
        border-bottom: 1px solid #eef0f2;
        z-index: 10;
    }
    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .avatar-wrapper {
        position: relative;
    }
    .avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .status-dot {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 10px;
        height: 10px;
        background: #2ecc71;
        border: 2px solid #fff;
        border-radius: 50%;
    }
    .details h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }
    .status-text {
        font-size: 12px;
        color: #95a5a6;
    }
    .actions .btn-icon {
        background: none;
        border: none;
        color: #95a5a6;
        font-size: 18px;
        margin-left: 15px;
        cursor: pointer;
        transition: color 0.3s;
    }
    .actions .btn-icon:hover {
        color: #3498db;
    }

    /* Messages Area */
    .chat-messages {
        flex: 1;
        padding: 25px;
        overflow-y: auto;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .message-wrapper {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        max-width: 70%;
        animation: fadeIn 0.3s ease;
    }
    .message-wrapper.me {
        align-self: flex-end;
        flex-direction: row-reverse;
    }
    .message-wrapper.other {
        align-self: flex-start;
    }
    .msg-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .message-bubble {
        padding: 12px 18px;
        border-radius: 18px;
        position: relative;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        font-size: 14px;
        line-height: 1.5;
    }
    .message-wrapper.me .message-bubble {
        background: linear-gradient(135deg, #17b93aff, #3e824bff);
        color: #fff;
        border-bottom-left-radius: 4px; /* Arabic layout flip check needed */
        border-bottom-right-radius: 18px;
    }
    /* Adjust border radius for RTL if needed, assuming LTR structure for now but text is Arabic */
    /* If RTL: */
    html[dir="rtl"] .message-wrapper.me .message-bubble {
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 4px;
    }
    html[dir="rtl"] .message-wrapper.other .message-bubble {
        border-bottom-right-radius: 18px;
        border-bottom-left-radius: 4px;
    }

    .message-wrapper.other .message-bubble {
        background: #ffffff;
        color: #2c3e50;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 4px;
    }
    /* If RTL: */
    html[dir="rtl"] .message-wrapper.other .message-bubble {
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 18px;
    }

    .sender-name {
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #7f8c8d;
    }
    .message-wrapper.me .sender-name {
        display: none;
    }
    .msg-attachment img {
        max-width: 200px;
        border-radius: 10px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .msg-attachment img:hover {
        transform: scale(1.02);
    }
    .msg-time {
        display: block;
        font-size: 10px;
        margin-top: 5px;
        opacity: 0.7;
        text-align: right;
    }
    .message-wrapper.me .msg-time {
        color: rgba(255,255,255,0.8);
    }

    /* Footer */
    .chat-footer {
        padding: 15px 25px;
        background: #ffffff;
        border-top: 1px solid #eef0f2;
    }
    .chat-form {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 30px;
        border: 1px solid #e9ecef;
        transition: border-color 0.3s;
    }
    .chat-form:focus-within {
        border-color: #3498db;
        background: #fff;
        box-shadow: 0 2px 10px rgba(52, 152, 219, 0.1);
    }
    .chat-input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 8px;
        outline: none;
        font-size: 14px;
        color: #2c3e50;
    }
    .btn-attach, .btn-send {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-attach {
        color: #7f8c8d;
    }
    .btn-attach:hover {
        background: #ecf0f1;
        color: #2c3e50;
    }
    .btn-send {
        color: #3498db;
        font-size: 18px;
    }
    .btn-send:hover {
        background: #e8f4fc;
        transform: translateX(-2px); /* RTL flip */
    }
    html[dir="rtl"] .btn-send:hover {
        transform: translateX(2px);
    }

    /* Modal */
    .img-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        padding-top: 50px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.9);
    }
    .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        animation: zoom 0.6s;
    }
    .close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    @keyframes zoom {
        from {transform:scale(0)} 
        to {transform:scale(1)}
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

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
      <div class="message-wrapper {{ $isMe ? 'me' : 'other' }}">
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
if(box) box.scrollTop = box.scrollHeight;

window.Echo.private(`conversation.${convId}`)
  .listen('message.sent', (e) => {
    const isMe = e.user.id === {{ auth()->id() }};
    const div = document.createElement('div');
    div.className = `message-wrapper ${isMe ? 'me' : 'other'}`;
    div.innerHTML = `
        ${!isMe ? `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(e.user.name)}&size=32&background=random" class="msg-avatar">` : ''}
        <div class="message-bubble">
            ${!isMe ? `<div class="sender-name">${e.user.name}</div>` : ''}
            ${e.attachment ? `<div class="msg-attachment"><img src="/storage/${e.attachment}" onclick="viewImage(this.src)"></div>` : ''}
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
    const fileInput = document.getElementById('fileInput');
    if (fileInput.files.length > 0) {
        // Could change the icon color or show a small indicator
        document.querySelector('.btn-attach').style.color = '#3498db';
    }
}
</script>
@endpush

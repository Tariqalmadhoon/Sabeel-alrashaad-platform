

@php
    $studentUser = auth()->user();
    $student = isset($student) ? $student : $studentUser; // fallback
    $avatarSrc =
        isset($student->image) && $student->image
            ? asset('images/' . $student->image->path)
            : 'https://ui-avatars.com/api/?background=random&name=' .
                urlencode($student->name ?? 'Student') .
                '&size=64';

    $unreadNotifications = $unreadNotifications ?? 3; // عدّل من الكنترولر
    $unreadMessagesCount = $unreadMessagesCount ?? 0; // عدّل من الكنترولر
@endphp



<style>


        .chat-indicator {
            position: absolute;
            top: 26px;
            right: 4px;
            /* بدّل left/right حسب مكان الأيقونة و RTL */
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: #059669;
            box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.7);
            animation: chatPulse 1.8s ease-out infinite, chatGlow 2.2s ease-in-out infinite;
        }

        @keyframes chatPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(5, 150, 105, .55)
            }

            70% {
                box-shadow: 0 0 0 10px rgba(5, 150, 105, 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(5, 150, 105, 0)
            }
        }

        @keyframes chatGlow {

            0%,
            100% {
                filter: drop-shadow(0 0 0 rgba(5, 150, 105, 0))
            }

            50% {
                filter: drop-shadow(0 0 6px rgba(5, 150, 105, .8))
            }
        }

</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
  <div class="container-fluid align-items-center">

    {{-- زر السايدبار للموبايل --}}
    <button id="sidebarToggle" class="btn btn-outline-success d-lg-none me-2" type="button">
      <i class="fas fa-bars"></i>
    </button>

    {{-- عنوان الصفحة --}}
    <span class="navbar-brand mb-0 h1 d-none d-lg-block">@yield('title', 'لوحة الطالب')</span>

    {{-- شريط الأدوات: أيقونات + بروفايل (قائمة واحدة فقط) --}}
    <ul id="topbar-actions" class="navbar-nav ms-auto align-items-center flex-row flex-nowrap gap-2">

      {{-- الإشعارات --}}
   <li class="nav-item dropdown" data-bs-display="static" data-bs-auto-close="outside">
  <a class="nav-link position-relative" href="#" id="notifDropdown" role="button"
     data-bs-toggle="dropdown" aria-expanded="false">
    <img src="{{ asset('assets/icon/bell-2.png') }}" alt="Notifications icon" width="25" height="25">
    @if ($unreadNotifications > 0)
      <span class="notification-badge">{{ $unreadNotifications }}</span>
    @endif
  </a>

{{-- داخل student/partials/navbar.blade.php --}}
<ul id="notifMenu" class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notifDropdown"
    style="min-width:320px; max-width:92vw;">
  <li class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <span class="fw-semibold">الإشعارات</span>
    <form id="markAllReadForm" action="{{ route('notifications.read_all') }}" method="post">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline-secondary">تحديد الكل كمقروء</button>
    </form>
  </li>

  @forelse(($notifList ?? collect()) as $n)
    <li data-notif-id="{{ $n->id }}" data-read="{{ $n->read ? '1' : '0' }}">
      <a class="dropdown-item py-3 d-flex align-items-start {{ $n->read ? '' : 'fw-semibold' }}" href="#"
         data-action="open-notif">
        <i class="fa-regular {{ $n->type==='memorization_approved' ? 'fa-circle-check text-success' : 'fa-bell text-success' }} me-2"></i>
        <div>
          <div class="d-flex align-items-center gap-2">
            <strong class="notif-title">{{ $n->title ?? 'إشعار جديد' }}</strong>
            @unless($n->read)
              <span class="badge rounded-pill bg-success-subtle text-success border border-success">جديد</span>
            @endunless
          </div>
          @if($n->message)
            <div class="text-muted small mt-1">{{ $n->message }}</div>
          @endif
          <div class="text-muted small mt-1">{{ $n->created_at->diffForHumans() }}</div>
        </div>
      </a>
    </li>
  @empty
    <li class="p-3 text-muted">لا توجد إشعارات بعد.</li>
  @endforelse

  <li><hr class="dropdown-divider"></li>
  {{-- <li><a class="dropdown-item text-center py-2" href="{{ route('notifications.index') }}">عرض كل الإشعارات</a></li> --}}
</ul>


</li>


      {{-- الرسائل --}}
      <li class="nav-item dropdown" data-bs-display="static" data-bs-auto-close="outside">
        <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button"
           data-bs-toggle="dropdown" aria-expanded="false" title="الرسائل">
          @if (($chat_unread ?? 0) > 0)
            {{-- <span class="notification-badge">{{ $chat_unread }}</span> --}}
               <span id="chatIndicator" class="chat-indicator" aria-label="رسائل جديدة"
                                        title="رسائل جديدة"></span>

          @endif
              <img src="{{ asset('assets/icon/chat.png') }}" alt="Notifications icon" width="25" height="25">

        </a>
        <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="messagesDropdown"
            style="min-width:360px; max-width:92vw;">
          <li class="p-3 border-bottom d-flex align-items-center justify-content-between">
            <span class="fw-semibold">الرسائل</span>
            <button class="btn btn-sm btn-success" data-bs-toggle="offcanvas" data-bs-target="#messagesOffcanvas">
              <i class="fa-solid fa-envelope-open-text me-1"></i> فتح اللوحة
            </button>
          </li>
          <li class="p-0">
            <div style="max-height:320px; overflow:auto;">
              @include('student.partials.messages-list')
            </div>
          </li>
          <li><hr class="dropdown-divider mb-0"></li>
          <li><a class="dropdown-item text-center py-2" href="#">فتح صندوق الوارد</a></li>
          <li>
            <button class="dropdown-item text-center py-2" data-bs-toggle="offcanvas" data-bs-target="#messagesOffcanvas">
              فتح اللوحة الجانبية
            </button>
          </li>
        </ul>
      </li>

      {{-- بروفايل --}}
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="profileDropdown"
           role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img class="img-profile rounded-circle shadow-sm" src="{{ $avatarSrc }}" alt="صورة الحساب"
               title="الإعدادات" width="40" height="40">
          <span class="d-none d-md-inline">{{ $studentUser->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown" style="max-width:92vw;">
          <li><a class="dropdown-item" href="{{ route('student.profile') }}"><img src="{{ asset('assets/icon/profile blak.png') }}" alt="profile icon" width="15" height="15" style="margin-left: 8px"> الملف الشخصي</a></li>
          <li><a class="dropdown-item" href="#"><img src="{{ asset('assets/icon/settingsblack.png') }}" alt="settings icon" width="15" height="15" style="margin-left: 8px">الإعدادات</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
              @csrf
              <button type="submit" class="dropdown-item"><img src="{{ asset('assets/icon/exit.png') }}" alt="exit icon" width="15" height="15" style="margin-left: 8px"> تسجيل الخروج</button>
            </form>
          </li>
        </ul>
      </li>

    </ul>
  </div>
</nav>

<script>



 (function () {
  const nav = document.querySelector('.navbar.sticky-top');
  if (!nav) return;
  const setVar = () => {
    document.documentElement.style.setProperty('--navbar-height', nav.offsetHeight + 'px');
  };
  setVar();
  window.addEventListener('resize', setVar);
})();

</script>

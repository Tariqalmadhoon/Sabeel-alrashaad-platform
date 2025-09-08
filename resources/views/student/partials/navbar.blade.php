

<style>



    /* 1) منع أي قصّ محتوى حول الأيقونات */
.navbar.sticky-top,
.navbar .container-fluid,
#topbar-actions{
  overflow: visible !important;
}

    /* أعلى من أي عناصر لاصقة */

/* 3) تحسين لمساحة النقر والمحاذاة */
#topbar-actions{ flex-wrap: nowrap !important; gap: .5rem; }
#topbar-actions .nav-link{
  min-height: 56px;
  display: flex; align-items: center;
  padding-inline: .5rem;
}

/* 4) الشارة (لو مش موجودة عندك) */


/* 5) الوضع الذكي على الشاشات الصغيرة (اجعل القوائم مثبتة ولا تدفع المحتوى) */
@media (max-width: 991.98px){ /* نفس breakpoint تبع navbar-expand-lg */
  .navbar .dropdown-menu{
    position: fixed !important;
    top: var(--navbar-height, 56px);        /* يتم ضبطها بالـ JS أدناه */
    inset-inline-end: 8px;                  /* RTL/LTR */
    left: auto;                             /* احتياط */
    width: min(420px, 94vw);
    max-height: calc(100vh - var(--navbar-height, 56px) - 16px);
    overflow: auto;
    border-radius: .75rem;
    box-shadow: 0 10px 30px rgba(0,0,0,.12);
  }

  /* لو القائمة طويلة جداً، لا تتجاوز الشاشة */
  .navbar .dropdown-menu .p-0 > div{
    max-height: calc(100vh - var(--navbar-height, 56px) - 80px);
    overflow: auto;
  }
}

/* 6) لا تسمح لأزرار داخل القائمة أنها تغيّر عرض الصفحة عند اللمس */
.dropdown-menu{
  -webkit-overflow-scrolling: touch;
}

</style>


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
          <i class="fas fa-bell"></i>
          @if ($unreadNotifications > 0)
            <span class="notification-badge">{{ $unreadNotifications }}</span>
          @endif
        </a>
        <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notifDropdown"
            style="min-width:320px; max-width:92vw;">
          <li class="p-3 border-bottom fw-semibold">الإشعارات</li>
          <li><a class="dropdown-item py-3" href="#"><i class="fa-regular fa-circle-check me-2 text-success"></i>تم اعتماد جلسة التسمّع</a></li>
          <li><a class="dropdown-item py-3" href="#"><i class="fa-regular fa-calendar me-2 text-primary"></i>موعد مراجعة غدًا 10:00</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-center py-2" href="#">عرض كل الإشعارات</a></li>
        </ul>
      </li>

      {{-- الرسائل --}}
      <li class="nav-item dropdown" data-bs-display="static" data-bs-auto-close="outside">
        <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button"
           data-bs-toggle="dropdown" aria-expanded="false" title="الرسائل">
          @if (($chat_unread ?? 0) > 0)
            <span class="notification-badge">{{ $chat_unread }}</span>
          @endif
          <i class="fa-solid fa-envelope"></i>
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
          <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i class="fas fa-user-circle me-2"></i> الملف الشخصي</a></li>
          <li><a class="dropdown-item" href="#"><i class="fas fa-gear me-2"></i> الإعدادات</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
              @csrf
              <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج</button>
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

  if (window.CURRENT_USER_ID && window.Echo) {
    window.Echo.private(`App.Models.User.${window.CURRENT_USER_ID}`)
      .listen('TestPing', (e) => {
        console.log('✅ وصل البث من TestPing:', e);
      });
  }
</script>

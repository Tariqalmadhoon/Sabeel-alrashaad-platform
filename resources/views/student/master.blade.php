<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','لوحة الطالب')</title>

  <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/student-dashboard.css') }}">

  @yield('css')
</head>
<body>

  {{-- Sidebar --}}
  @include('student.partials.sidebar')

  <div class="main-content">
    {{-- Navbar --}}
    @include('student.partials.navbar')

    <main class="container-fluid py-4 px-4">
      @yield('content')
    </main>
  </div>

  {{-- Core JS --}}
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- === Echo + Pusher (CDN) — مرة واحدة فقط === --}}
  <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>
  <script>
    // Pusher.logToConsole = true; // فعلها لو بدك تشخيص
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    window.Echo = new Echo({
      broadcaster: 'pusher',
      key: '{{ config('broadcasting.connections.pusher.key') }}',
      cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
      forceTLS: true,
      authEndpoint: '/broadcasting/auth',
      withCredentials: true,
      authorizer: (channel, options) => ({
        authorize: (socketId, callback) => {
          fetch('/broadcasting/auth', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ socket_id: socketId, channel_name: channel.name })
          })
          .then(r => r.json()).then(d => callback(false, d))
          .catch(err => callback(true, err));
        }
      })
    });

    // === اشتراك إشعارات المستخدم (رجعناه هنا بدل app.js) ===

  (function(){
    const userId = {{ auth()->id() ?? 'null' }};
    if (!userId || !window.Echo) return;

    // === الاستماع لحدثنا المخصّص على قناة user.{id} ===
    window.Echo.private(`user.${userId}`)
      .listen('.notification.created', (e) => {
        // 1) زِد الشارة
        const badge = document.querySelector('#notifDropdown .notification-badge');
        if (badge) {
          badge.textContent = String((parseInt(badge.textContent || '0',10) + 1));
        } else {
          const a = document.getElementById('notifDropdown');
          if (a) {
            const span = document.createElement('span');
            span.className = 'notification-badge';
            span.textContent = '1';
            a.appendChild(span);
          }
        }

        // 2) أضِف عنصر جديد أعلى قائمة الإشعارات
        const menu = document.getElementById('notifMenu');
        if (!menu) return;

        const li = document.createElement('li');
        li.setAttribute('data-notif-id', e.id);
        li.setAttribute('data-read', '0');

        const a  = document.createElement('a');
        a.href   = '#';
        a.className = 'dropdown-item py-3 d-flex align-items-start fw-semibold';
        a.setAttribute('data-action','open-notif');

        const icon = document.createElement('i');
        icon.className = (e.type === 'memorization_approved')
          ? 'fa-regular fa-circle-check text-success me-2'
          : 'fa-regular fa-bell text-primary me-2';

        const wrap = document.createElement('div');
        const strong = document.createElement('strong');
        strong.className = 'notif-title';
        strong.textContent = e.title || 'إشعار جديد';

        const badgeNew = document.createElement('span');
        badgeNew.className = 'badge rounded-pill bg-success-subtle text-success border border-success ms-2';
        badgeNew.textContent = 'جديد';

        wrap.appendChild(strong);
        wrap.appendChild(badgeNew);

        if (e.message) {
          const msg = document.createElement('div');
          msg.className = 'text-muted small mt-1';
          msg.textContent = e.message;
          wrap.appendChild(msg);
        }
        if (e.created_at) {
          const meta = document.createElement('div');
          meta.className = 'text-muted small mt-1';
          meta.textContent = e.created_at;
          wrap.appendChild(meta);
        }

        a.appendChild(icon);
        a.appendChild(wrap);
        li.appendChild(a);

        // إدراج بعد عنوان القائمة مباشرة (العنوان هو أول li)
        const firstContent = menu.children[1] || null;
        menu.insertBefore(li, firstContent);

        // (اختياري) التوست الجميل:
        // const toast = new bootstrap.Toast(Object.assign(
        //   document.body.insertAdjacentHTML('beforeend',
        //     `<div class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index:1080">
        //        <div class="toast text-bg-success mb-2"><div class="toast-body">${e.title || 'إشعار جديد'}</div></div>
        //      </div>`).lastChild
        // )); toast.show();
      });

    // ملاحظة: هذا المستمع بـيغطي إشعاراتك المخصّصة.
    // لو بدك كمان تدعم Laravel Notifications القياسية، يبقى احتفظ بالمستمع التالي أيضًا:
    // window.Echo.private(`App.Models.User.${userId}`).notification((notification)=>{ ... });
  })();
  </script>

  {{-- سكربتاتك الخاصة --}}
  <script src="{{ asset('assets/js/student-dashboard.js') }}"></script>
   @stack('js')
</body>
</html>



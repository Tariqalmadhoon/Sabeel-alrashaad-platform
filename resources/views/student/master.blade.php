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

  <style>
    :root {
      --student-green-50: #ecfdf3;
      --student-green-100: #d1fae5;
      --student-green-200: #a7f3d0;
      --student-green-300: #6ee7b7;
      --student-green-400: #34d399;
      --student-green-500: #10b981;
      --student-green-600: #059669;
      --student-green-700: #047857;
      --student-green-800: #065f46;
      --student-green-900: #064e3b;
      --primary-color: var(--student-green-600);
      --secondary-color: var(--student-green-700);
      --accent-color: #c9f0df;
      --soft-bg: rgba(5, 150, 105, 0.06);
      --sep: rgba(5, 150, 105, 0.22);
      --done: var(--student-green-600);
      --ring: rgba(5, 150, 105, 0.18);
      --student-gradient: linear-gradient(135deg, var(--student-green-600), #0fb17d);
      --student-gradient-soft: linear-gradient(180deg, rgba(5, 150, 105, 0.08), rgba(5, 150, 105, 0.02));
    }

    .sidebar {
      background: linear-gradient(180deg, var(--student-green-600) 0%, #0ca174 45%, var(--student-green-700) 100%);
    }

    .navbar {
      box-shadow: 0 2px 14px rgba(5, 150, 105, 0.08);
    }

    .navbar .notification-badge {
      background: var(--student-green-700);
    }

    .img-profile {
      border-color: rgba(5, 150, 105, 0.28);
    }

    .gradient-card-header {
      background: var(--student-gradient);
      color: #fff;
    }

    .page-hero {
      background: var(--student-gradient-soft);
      border: 1px solid rgba(5, 150, 105, 0.14);
    }

    .soft-dot {
      background: linear-gradient(135deg, var(--student-green-600), #0fb17d);
      box-shadow: 0 0 0 .25rem rgba(5, 150, 105, 0.16);
    }

    .count-badge,
    .state-todo {
      background: rgba(5, 150, 105, 0.06);
      border-color: rgba(5, 150, 105, 0.18);
      color: var(--student-green-800);
    }

    .state-done {
      color: var(--student-green-700);
      background: rgba(5, 150, 105, 0.12);
      border-color: rgba(5, 150, 105, 0.28);
    }

    .notification-badge,
    .badge.bg-success,
    .badge-success {
      background-color: var(--student-green-600) !important;
      color: #fff;
    }

    .progress-bar,
    .progress-bar-container .progress-bar {
      background-color: var(--student-green-600) !important;
    }

    .btn-primary,
    .btn-success {
      background-color: var(--student-green-600);
      border-color: var(--student-green-600);
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active,
    .btn-success:hover,
    .btn-success:focus,
    .btn-success:active {
      background-color: var(--student-green-700);
      border-color: var(--student-green-700);
      box-shadow: 0 10px 20px rgba(5, 150, 105, 0.22);
    }

    .btn-outline-success,
    .btn-outline-primary {
      color: var(--student-green-700);
      border-color: var(--student-green-500);
    }

    .btn-outline-success:hover,
    .btn-outline-success:focus,
    .btn-outline-primary:hover,
    .btn-outline-primary:focus {
      background: var(--student-green-600);
      color: #fff;
      border-color: var(--student-green-600);
      box-shadow: 0 10px 20px rgba(5, 150, 105, 0.18);
    }

    .btn-link {
      color: var(--student-green-700);
    }

    .nav-pills .nav-link.active,
    .nav-pills .show > .nav-link {
      background-color: var(--student-green-600);
      border-color: var(--student-green-600);
      color: #fff;
    }

    .nav-pills .nav-link {
      color: var(--student-green-700);
    }

    .bg-success-subtle {
      background-color: var(--student-green-50) !important;
      color: var(--student-green-700) !important;
      border-color: rgba(5, 150, 105, 0.22) !important;
    }

    .text-success,
    .text-primary {
      color: var(--student-green-700) !important;
    }

    .border-success,
    .border-primary {
      border-color: var(--student-green-600) !important;
    }

    .alert-success {
      background-color: var(--student-green-50);
      color: var(--student-green-800);
      border: 1px solid rgba(5, 150, 105, 0.2);
    }

    .alert-danger {
      background-color: #e2f3eb;
      color: var(--student-green-800);
      border: 1px solid rgba(5, 150, 105, 0.22);
    }
  </style>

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
          : 'fa-regular fa-bell text-success me-2';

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

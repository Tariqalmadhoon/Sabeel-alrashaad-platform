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

  @stack('css')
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
      if(!userId) return;

      // قناة الإشعارات الخاصة بالمستخدم
      window.Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
          console.log('Student notification:', notification);

          // مثال بسيط: Toast عبر Bootstrap
          const msg = (notification.message ?? '') + (notification.title ? ' — ' + notification.title : '');
          const areaId = 'toastArea';
          let area = document.getElementById(areaId);
          if(!area){
            area = document.createElement('div');
            area.id = areaId;
            area.className = 'toast-container position-fixed bottom-0 start-0 p-3';
            area.style.zIndex = 1080;
            document.body.appendChild(area);
          }

          const html = `
            <div class="toast align-items-center text-bg-success border-0 mb-2" role="alert">
              <div class="d-flex">
                <div class="toast-body">${msg || 'إشعار جديد'}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
              </div>
            </div>`;
          area.insertAdjacentHTML('beforeend', html);
          const toastEl = area.lastElementChild;
          (new bootstrap.Toast(toastEl)).show();

          // (اختياري) حدث بادج الإشعارات لو عندك عنصر بالـNavbar
          const badge = document.getElementById('notifBadge');
          if (badge) { badge.innerText = (parseInt(badge.innerText||'0',10)+1); }
        });
    })();
  </script>

  {{-- سكربتاتك الخاصة --}}
  <script src="{{ asset('assets/js/student-dashboard.js') }}"></script>
   @stack('js')
</body>
</html>



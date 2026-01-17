<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة المعلم')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    {{-- css Data Table --}}
    <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
{{--
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script> --}}




     {{-- @vite(['resources/css/app.css','resources/js/app.js']) --}}


    <!-- Custom CSS -->
    @yield('css')


    <style>
        :root {
            /* Teacher Dashboard Design System - Primary: #059669 */
            --primary-color: #059669;
            --secondary-color: #047857;
            --accent-color: rgba(5, 150, 105, 0.15);
            --sidebar-width: 280px;
            --transition-speed: 0.3s;
            
            /* Teacher Green Theme Variables */
            --teacher-green: #059669;
            --teacher-green-dark: #047857;
            --teacher-green-rgb: 5, 150, 105;
            --teacher-green-gradient: linear-gradient(135deg, #059669 0%, #10b981 55%, #34d399 100%);
            --teacher-green-gradient-dark: linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%);
            --teacher-green-light: rgba(5, 150, 105, 0.08);
            --teacher-green-focus: rgba(5, 150, 105, 0.35);
        }

        body {
            background-color: #f8fafc;
            font-family: 'Tajawal', sans-serif;
            color: #333;
            overflow-x: hidden;
        }

        /* بدّل تعريف .sidebar بهذا */
        .sidebar {
            background: linear-gradient(
           135deg,
         #047857 0%,
         #059669 35%,
         #10b981 70%,
         #059669 100% );
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            /* يخلي الارتفاع يملأ الشاشة */
            width: var(--sidebar-width);
            color: #fff;
            box-shadow: 2px 0 10px rgba(0, 0, 0, .1);
            transition: all var(--transition-speed) ease;
            z-index: 1000;

            /* المهمين */
            height: 100dvh;
            /* بديل أدق من 100vh على الجوال */
            overflow-y: auto;
            /* يفعّل السكرول */
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            /* سلاسة على iOS */
            scrollbar-width: thin;
            /* فايرفوكس */
        }
        .btn-success {
  background: var(--teacher-green-gradient) !important;
  border-color: var(--teacher-green) !important;
  color: #fff !important;
  box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);
  transition: all 0.3s ease;
}
        .btn-success:hover {
  background: var(--teacher-green-gradient-dark) !important;
  border-color: var(--teacher-green-dark) !important;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
}
        .btn-outline-success {
  color: var(--teacher-green) !important;
  border-color: var(--teacher-green) !important;
}
        .btn-outline-success:hover {
  background: var(--teacher-green) !important;
  color: #fff !important;
}
        .text-success {
  color: var(--teacher-green) !important;
}
        .bg-success {
  background: var(--teacher-green) !important;
}

        /* لو بتستخدم وضع مطوي */
        .sidebar-collapsed {
            right: calc(-1 * var(--sidebar-width) + 60px);
        }

        /* تحسين شكل الشريط (اختياري) */
        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, .08);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .25);
            border-radius: 8px;
        }
.sidebar .nav-item img {
         width: 26px;
         height: 26px;
         margin-left: 10px;
           }
        /* على الشاشات الصغيرة خلي السايدبار يغطي بدون ما يكسر السكرول */
        @media (max-width: 992px) {
            .sidebar {
                right: -100%;
            }

            .sidebar.show {
                right: 0;
                z-index: 9999;
            }

            .main-content {
                margin-right: 0;
            }
        }


        .main-content {
            margin-right: var(--sidebar-width);
            transition: all var(--transition-speed) ease;
        }

        .dashboard-card {
            border-radius: 12px;
            color: white;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-color);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 10px;
            background-color: #ff4757;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 992px) {
            .sidebar {
                right: -100%;
            }

            .sidebar.show {
                right: 0;
                z-index: 9999;
            }

            .main-content {
                margin-right: 0;
            }
        }
    </style>
</head>

<body>





    <!-- Sidebar -->
    @include('teacher.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->

        @include('teacher.navbar')

        <!-- Page Content -->
        <main class="container-fluid py-4 px-4">
            @yield('content')
        </main>
    </div>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-success btn-floating shadow"
        style="position: fixed; bottom: 20px; left: 20px; display: none;">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    {{---بديل vite ---}}

    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>


<script>
  // Debug مؤقت
  Pusher.logToConsole = true;

  // اجلب CSRF من الميتا
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // تهيئة واحدة فقط
  window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '{{ config('broadcasting.connections.pusher.key') }}',
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
    forceTLS: true,
    authorizer: (channel, options) => ({
      authorize: (socketId, callback) => {
        fetch('/broadcasting/auth', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({ socket_id: socketId, channel_name: channel.name })
        })
        .then(r => r.json()).then(d => callback(false, d))
        .catch(err => callback(true, err));
      }
    })
  });

  // اشترك بقناة المعلّم (قناتنا المخصّصة)
  const USER_ID = {{ auth()->id() ?? 'null' }};
  if (USER_ID) {
    window.Echo.private(`user.${USER_ID}`)
      .listen('.notification.created', (e) => {
        console.log('[Teacher] notif event:', e);
        // هنا استدعِ نفس دالة الإضافة عندك (من navbar) إن بدك:
        // renderNotif(e);
        // أو على الأقل زد العداد:
        const badge = document.querySelector('#notificationsDropdown .notification-badge');
        if (badge) {
          const n = parseInt((badge.dataset.count || badge.textContent || '0').replace(/\D/g,'')) || 0;
          badge.style.display = 'inline-block';
          badge.dataset.count = String(n+1);
          badge.textContent = (n+1 > 99) ? '99+' : String(n+1);
        }
      })
      .subscribed(() => console.log('[Teacher] subscribed user.' + USER_ID))
      .error(err => console.error('[Teacher] channel error:', err));
  }
</script>


<script>
  window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '{{ config('broadcasting.connections.pusher.key') }}',
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
    forceTLS: true,
    authEndpoint: '/broadcasting/auth',
    withCredentials: true,
  });
</script>

    <!-- Custom JS -->
    <script>
        // Back to top button
        $(document).ready(function() {
            $(window).scroll(function() {
                if ($(this).scrollTop() > 200) {
                    $('#backToTop').fadeIn();
                } else {
                    $('#backToTop').fadeOut();
                }
            });

            $('#backToTop').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 'smooth');
                return false;
            });

            // Toggle sidebar on mobile
            $('#sidebarToggle').click(function() {
                $('.sidebar').toggleClass('show');
            });

            // Close sidebar when clicking outside on mobile
            $(document).click(function(e) {
                if ($(window).width() <= 992) {
                    if (!$(e.target).closest('.sidebar').length && !$(e.target).is('#sidebarToggle')) {
                        $('.sidebar').removeClass('show');
                    }
                }
            });

            // Add active class to current nav item
            $('.nav-link').each(function() {
                if ($(this).attr('href') === window.location.pathname) {
                    $(this).addClass('active');
                }
            });
        });
    </script>



    @stack('js')
    {{-- script Data Table --}}
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <!-- ===== JS (رتيب مضبوط) ===== -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>






    <script>
        $(document).ready(function() {
            var lang = '{{ app()->getLocale() }}'; // الحصول على اللغة الحالية من Laravel
            var languageOptions = {};

            if (lang === 'ar') {
                languageOptions = {
                    "paginate": {
                        "info": "عرض _START_ إلى _END_ من _TOTAL_ إدخالات",
                        "next": "التالي",
                        "previous": "السابق"
                    },
                    "sSearch": "بحث:",
                    "lengthMenu": "عرض _MENU_ سجل"
                };
            } else {
                languageOptions = {
                    "paginate": {
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "next": "Next",
                        "previous": "Previous"
                    },
                    "sSearch": "Search:",
                    "lengthMenu": "Show _MENU_ records"
                };
            }

            $('#datatable').DataTable({
                "pagingType": "simple_numbers",
                "language": languageOptions,
                "ordering": false
            });
        });
    </script>









<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="{{ asset('js/echo.iife.min.js') }}"></script> {{-- إن ما عندك، استخدم CDN للـ Echo IIFE --}}

<script>
  // إعداد Echo مع Pusher
  window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '{{ config('broadcasting.connections.pusher.key') }}',
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
    forceTLS: true,
    // لو بتستخدم auth للقنوات الخاصة:
    authorizer: (channel, options) => ({
      authorize: (socketId, callback) => {
        fetch("/broadcasting/auth", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({ socket_id: socketId, channel_name: channel.name })
        })
        .then(res => res.json())
        .then(data => callback(false, data))
        .catch(err => callback(true, err));
      }
    })
  });

  // اشترك بقناة إشعارات المستخدم الحالية
  const userId = {{ auth()->id() }};
  window.Echo.private(`App.Models.User.${userId}`)
    .notification((notification) => {
      // notification = نفس toArray() اللي رجعناه من النوتيفيكيشن
      // مثال: اعرض Toast وبادج، وأضف عنصر في قائمة الإشعارات
      console.log('New notification:', notification);

      // Toast بسيط (Bootstrap)
      const msg = notification.message + ' — ' + notification.title;
      if (window.bootstrap && document.getElementById('toastArea')) {
        const html = `
          <div class="toast align-items-center text-bg-success border-0 mb-2" role="alert">
            <div class="d-flex">
              <div class="toast-body">
                ${msg}
              </div>
              <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
          </div>`;
        const area = document.getElementById('toastArea');
        area.insertAdjacentHTML('beforeend', html);
        const toastEl = area.lastElementChild;
        (new bootstrap.Toast(toastEl)).show();
      } else {
        alert(msg);
      }

      // حدّث عدّاد الإشعارات إن عندك Badge
      const badge = document.getElementById('notifBadge');
      if (badge) { badge.innerText = (parseInt(badge.innerText||'0',10)+1); }

      // (اختياري): أضف سطر للقائمة المنسدلة للإشعارات
      const list = document.getElementById('notifList');
      if (list) {
        list.insertAdjacentHTML('afterbegin',
          `<li class="dropdown-item small">
             <a href="${notification.url}">${notification.title}</a>
             <div class="text-muted">${notification.message}</div>
           </li>`);
      }
    });
</script>

{{-- مكان لعرض التوستات --}}
<div id="toastArea" class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index:1080"></div>

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title> @yield('title')</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    {{-- <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
 --}}

    <link href="{{ asset('assets/css/sb-admin-2.css') }}?v={{ filemtime(public_path('assets/css/sb-admin-2.css')) }}" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    {{-- css Data Table --}}
    <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">



    <style>
        :root {
            --supervisor-green: #059669;
            --supervisor-green-rgb: 5, 150, 105;
            --bs-success: var(--supervisor-green);
            --bs-success-rgb: var(--supervisor-green-rgb);
        }

        body {
            font-family: 'Tajawal', sans-serif;
        }



        .bg-gradient-green {
            background: linear-gradient(to bottom,
                    var(--supervisor-green) 0%,
                    var(--supervisor-green) 100%);
            color: white;
        }

        .btn-primary {
            border: none;
            background-color: var(--supervisor-green);
        }

        .btn-primary:hover {
            background-color: var(--supervisor-green);
            opacity: 0.92;
        }
         a {
            color: white;
            transition: color 0.3s;
        }

        a:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        .nav-link:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        /* تعديل ألوان عناصر collapse */
.collapse-item {
    background: transparent !important;
    color: white !important;
}

.collapse-item:hover {
    background: transparent !important;
    color: rgba(255, 255, 255, 0.8) !important;
}

.sidebar .collapse-item.active {
    background: transparent !important;
    color: #fff !important;
}


        .sidebar .nav-link.active {
            color: white !important;
        }

        .sidebar .nav-item img {
         width: 26px;
         height: 26px;
         margin-left: 10px;
           }

        .text-success,
        .text-green {
            color: var(--supervisor-green) !important;
        }

        .bg-success,
        .badge-success,
        .border-success,
        .btn-success,
        .btn-success:focus,
        .btn-success:active,
        .btn-success:hover {
            background-color: var(--supervisor-green) !important;
            border-color: var(--supervisor-green) !important;
        }

        .btn-success:hover {
            opacity: 0.92;
        }

        .btn-outline-success {
            color: var(--supervisor-green) !important;
            border-color: var(--supervisor-green) !important;
        }

        .btn-outline-success:hover,
        .btn-outline-success:focus,
        .btn-outline-success:active {
            background-color: var(--supervisor-green) !important;
            border-color: var(--supervisor-green) !important;
            color: #fff !important;
        }

        .topbar .dropdown-list .dropdown-header {
            background-image: linear-gradient(135deg, var(--supervisor-green), var(--supervisor-green));
            border: none;


        }



    </style>




    @if (App::getLocale() == 'ar')
        <style>
            .topbar .dropdown .dropdown-menu {
                right: 2%;
            }






            body {
                direction: rtl;
                text-align: right;
            }

            .colors {
                right: unset;
                left: -60px;
            }

            .colors.open {
                right: unset;
                left: 0;
            }

            .sidebar {
                padding: 0
            }

            .sidebar .nav-item .nav-link {
                text-align: right;
            }

            .sidebar .nav-item .nav-link[data-toggle=collapse]::after {
                float: left;
                transform: rotate(180deg)
            }

            .ml-auto,
            .mx-auto {
                margin-left: unset !important;
                margin-right: auto !important;

            }

            @media (max-width: 767px) {
                .sidebar .nav-item .collapse {
                    right: 111px;

                }
            }





        </style>
    @endif

    <style>
                   /*chat*/



        .chat-indicator {
            position: absolute;
            top: 26px;
            right: 10px;
            /* بدّل left/right حسب مكان الأيقونة و RTL */
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: var(--supervisor-green);
            box-shadow: 0 0 0 0 rgba(var(--supervisor-green-rgb), 0.7);
            animation: chatPulse 1.8s ease-out infinite, chatGlow 2.2s ease-in-out infinite;
        }

        @keyframes chatPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(var(--supervisor-green-rgb), .55)
            }

            70% {
                box-shadow: 0 0 0 10px rgba(var(--supervisor-green-rgb), 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(var(--supervisor-green-rgb), 0)
            }
        }

        @keyframes chatGlow {

            0%,
            100% {
                filter: drop-shadow(0 0 0 rgba(var(--supervisor-green-rgb), 0))
            }

            50% {
                filter: drop-shadow(0 0 6px rgba(var(--supervisor-green-rgb), .8))
            }
        }



              #alertsMenu .dropdown-item.unread { background: rgba(var(--supervisor-green-rgb),.08); }
  #alertsMenu .dropdown-item.read   { opacity:.9; }


    </style>

    @yield('css')
</head>



<body id="page-top">

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script>
        window.CURRENT_USER_ID = {{ auth()->id() }};
    </script>






    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-green sidebar sidebar-dark accordion" id="accordionSidebar">




            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('supervisor.index') }}">
                <div class="sidebar-brand-icon">
                   <img src="{{ asset('assets/icon/quran.png') }}" alt="site icon" width="50" height="50">
                </div>
                <div class="sidebar-brand-text mx-3 fs-4 fw-bold">سبيل الرشاد</div>
            </a>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('supervisor.index') }}">
                    <img src="{{ asset('assets/icon/speedometer.png') }}" alt="Dashboard icon">
                    <span>{{ __('supervisor.dashboard') }} <b>' المشرف '</b> </span>

                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">


            <!-- Nav Item - إدارة المستخدمين -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers"
                    aria-expanded="true" aria-controls="collapseUsers">
                    <img src="{{ asset('assets/icon/training.png') }}" alt="trainer icon">
                    <span>{{ __('supervisor.usermanege') }}</span>
                </a>
                <div id="collapseUsers" class="collapse" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.users.index') }}">{{ __('supervisor.userslist') }}</a>

                    </div>
                </div>
            </li>




            <!-- Nav Item - إدارة المجموعات -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseGroups"
                    aria-expanded="true" aria-controls="collapseGroups">
                    <img src="{{ asset('assets/icon/people.png') }}" alt="people icon">
                    <span>{{ __('supervisor.groups') }}</span>
                </a>
                <div id="collapseGroups" class="collapse" aria-labelledby="headingGroups"
                    data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.groups.index') }}">{{ __('supervisor.group_list') }}</a>
                        <a class="collapse-item"
                            href="{{ route('supervisor.groups.create') }}">{{ __('supervisor.add_group') }}</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - تسجيل الطلاب -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudents"
                    aria-expanded="true" aria-controls="collapseStudents">
                    <img src="{{ asset('assets/icon/add-user.png') }}" alt="add icon">
                    <span>{{ __('supervisor.students') }}</span>
                </a>
                <div id="collapseStudents" class="collapse" aria-labelledby="headingStudents"
                    data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.enrollments.index') }}">{{ __('supervisor.student_list') }}</a>

                    </div>
                </div>
            </li>

            <!-- Nav Item - الحضور -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance"
                    aria-expanded="true" aria-controls="collapseAttendance">
                  <img src="{{ asset('assets/icon/attendant-list.png') }}" alt="attendant icon">
                    <span>{{ __('supervisor.attendance') }}</span>
                </a>
                <div id="collapseAttendance" class="collapse" aria-labelledby="headingAttendance"
                    data-parent="#accordionSidebar">
                    <div class="py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.attendances.index') }}">{{ __('supervisor.attendance_log') }}</a>
                        <a class="collapse-item"
                            href="{{ route('supervisor.attendances.create') }}">{{ __('supervisor.add_attendance') }}</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - التسميع -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTasmie"
                    aria-expanded="true" aria-controls="collapseTasmie">
                    <img src="{{ asset('assets/icon/voice.png') }}" alt="voice icon">
                    <span>{{ __('supervisor.tasmie') }}</span>
                </a>
                <div id="collapseTasmie" class="collapse" aria-labelledby="headingTasmie"
                    data-parent="#accordionSidebar">
                    <div class="py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.memorizations.index') }}">{{ __('supervisor.tasmie_list') }}</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - المراجعة -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReview"
                    aria-expanded="true" aria-controls="collapseReview">
                    <img src="{{ asset('assets/icon/review.png') }}" alt="review icon">
                    <span>{{ __('supervisor.review') }}</span>
                </a>
                <div id="collapseReview" class="collapse" aria-labelledby="headingReview"
                    data-parent="#accordionSidebar">
                    <div class="py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('supervisor.revisions.index') }}">{{ __('supervisor.review_schedule') }}</a>
                        <a class="collapse-item"
                            href="{{ route('supervisor.revisions.create') }}">{{ __('supervisor.review_add') }}</a>
                    </div>
                </div>
            </li>
            {{-- Nav Item - جلسات عن بعد --}}
              <li class="nav-item mt-2">
          <a class="nav-link d-flex align-items-center"
             href="{{ route('supervisor.remote-sessions.index') }}">
                                <img src="{{ asset('assets/icon/camcorder.png') }}" alt="site icon">
           <span>{{ __('supervisor.session') }}</span>
          </a>
        </li>


             <!-- تقارير عامة (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="{{route('supervisor.reports.index')}}">
                    <img src="{{ asset('assets/icon/chart.png') }}" alt="chart icon">
                    <span>{{ __('تقارير وإحصاءات') }}</span>
                </a>
            </li>

            <!-- Nav Item - التقييمات -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseEvaluation" aria-expanded="true" aria-controls="collapseEvaluation">
                    <img src="{{ asset('assets/icon/star.png') }}" alt="star icon">
                    <span>{{ __('supervisor.evaluation') }}</span>
                </a>
                <div id="collapseEvaluation" class="collapse" aria-labelledby="headingEvaluation"
                    data-parent="#accordionSidebar">
                    <div class="py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('supervisor.evaluations.index')}}">{{ __('supervisor.evaluation_results') }}</a>
                    </div>
                </div>
            </li>





            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>




                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav   ml-auto">
                        <li class="nav-item d-flex align-items-center ml-auto ">
                            <span class="badge badge-success px-3 py-1" style="font-size: 14px; align-items: center;
                              background-color: var(--supervisor-green);   border-radius: 13px;">

                                @if (Auth::user() && Auth::user()->center)
                                    {{ Auth::user()->center->name }}
                                @else
                                    <p class="mt-2">لا يوجد مركز مرتبط بهذا المستخدم</p>
                                @endif

                            </span>
                        </li>
                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>



                        <!-- Nav Item - Language Switcher -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-globe fa-fw"></i>
                                <span class="badge badge-dark    badge-counter">{{ app()->getLocale() }}</span>
                            </a>

                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="languageDropdown">
                                <h6 class="dropdown-header">
                                    اختر اللغة / Choose Language
                                </h6>

                                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                    <a class="dropdown-item d-flex align-items-center" rel="alternate"
                                        hreflang="{{ $localeCode }}"
                                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        <div class="mr-2">
                                            <i class="fas fa-language text-info"></i>
                                        </div>
                                        <div>
                                            <span class="font-weight-bold">{{ $properties['native'] }}</span>
                                        </div>
                                    </a>
                                @endforeach

                                <a class="dropdown-item text-center small text-gray-500" href="#">X</a>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('supervisor.chat.index') }}">
                                {{-- بدّل prefix حسب اللوحة --}}
                             <img src="{{ asset('assets/icon/chat.png') }}" alt="site icon" width="26" height="26">

                                @if (($chat_unread ?? 0) > 0)
                                    {{-- <span class="badge badge-danger badge-counter"> {{ $chat_unread }}</span> --}}

                                      <span id="chatIndicator" class="chat-indicator" aria-label="رسائل جديدة"
                                        title="رسائل جديدة"></span>


                                @endif
                            </a>
                        </li>







                        <!-- Nav Item - Alerts -->
                     {{-- داخل <ul class="navbar-nav ml-auto"> في ماستر المشرف --}}
<li class="nav-item dropdown no-arrow mx-1">
  <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown">
    <img src="{{ asset('assets/icon/bell-2.png') }}" alt="bell" width="26" height="26">
    <span id="alertsBadge" class="badge badge-danger badge-counter">
      {{ $unreadCount ?? 0 }}ٍ
    </span>
  </a>

  <div style="right: -290px;" id="alertsMenu" class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
       aria-labelledby="alertsDropdown" style="min-width:22rem;">
    <h6 class="dropdown-header">Alerts Center</h6>

    @php
      // نفس أسلوب الأدمن: أعرض آخر 5 إشعارات
      use App\Models\Notification as AppNotif;
      $uid = auth()->id();
      $unreadCount = $unreadCount ?? ($uid ? AppNotif::where('user_id',$uid)->where('read',false)->count() : 0);
      $list = $uid ? AppNotif::where('user_id',$uid)->latest()->take(5)->get() : collect();
    @endphp

    @forelse($list as $n)
      <a class="dropdown-item d-flex align-items-center {{ $n->read ? '' : 'font-weight-bold' }}"
         href="#"
         data-notif-id="{{ $n->id }}"
         data-read="{{ $n->read ? '1' : '0' }}"
         data-url="{{ route('supervisor.notifications.markAsRead', $n) }}">
        <div class="mr-3">
          <div class="icon-circle {{ $n->type === 'attendance_submitted' ? 'bg-success' : 'bg-primary' }}">
            <i class="fas {{ $n->type === 'attendance_submitted' ? 'fa-check' : 'fa-bell' }} text-white"></i>
          </div>
        </div>
        <div>
          <div class="small text-gray-500">{{ optional($n->created_at)->toDateTimeString() }}</div>
          <span class="font-weight-bold">{{ $n->message ?? ($n->title ?? 'إشعار جديد') }}</span>
        </div>
      </a>
    @empty
      <div class="px-3 py-2 text-muted small">لا توجد إشعارات بعد.</div>
    @endforelse
  </div>
</li>



                        <!-- User Dropdown Menu -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold">{{ $supervisor->name }}</span>
                                @php
                                    $src = $supervisor->image
                                        ? asset('images/' . $supervisor->image->path)
                                        : 'https://ui-avatars.com/api/?background=random&name=' .
                                            urlencode($supervisor->name) .
                                            '&size=40';
                                @endphp
                                <img class="img-profile rounded-circle shadow-sm"
                                    style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #f8f9fc;"
                                    src="{{ $src }}" alt="{{ $supervisor->name }} profile picture"
                                    title="Profile settings">
                            </a>

                            <!-- Dropdown Menu -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in py-0"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-header  text-white" style="background-color: var(--supervisor-green);">
                                    <h6 class="m-0 font-weight-bold">{{ $supervisor->name }}</h6>
                                    <small
                                        class="text-white-50">{{ $supervisor->email ?? 'supervisoristrator' }}</small>
                                </div>

                                <div class="dropdown-divider m-0"></div>

                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('supervisor.profile') }}">
                                    <img src="{{ asset('assets/icon/profile blak.png') }}" alt="chart icon"width="20" height="20" style="margin-left: 8px">
                                    <span>Profile</span>
                                    <span class="badge  ml-auto"
                                        style="background-color: var(--supervisor-green); color:#f8f9fc;">New</span>
                                </a>

                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <img src="{{ asset('assets/icon/settingsblack.png') }}" alt="settings icon"width="20" height="20" style="margin-left: 8px">
                                    <span>Settings</span>
                                </a>

                                <a class="dropdown-item d-flex align-items-center" href="#">
                                   <img src="{{ asset('assets/icon/Activitylog.png') }}" alt="Activitylog icon"width="20" height="20" style="margin-left: 8px">
                                    <span>Activity Log</span>
                                </a>

                                <div class="dropdown-divider"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item d-flex align-items-center" type="submit">
                                        <img src="{{ asset('assets/icon/exit.png') }}" alt="exit icon"width="20" height="20" style="margin-left: 8px">
                                        <span>{{ __('supervisor.out') }}</span>
                                    </button>
                                </form>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    @yield('content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Sabeel Alrashaad {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <!-- === Realtime (Pusher + Laravel Echo) === -->
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>

<script>

  // مفاتيح من config (كما عندك)
  const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  window.Echo = new window.Echo({
    broadcaster: 'pusher',
    key: "{{ config('broadcasting.connections.pusher.key') }}",
    cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
    forceTLS: true,
    authEndpoint: '/broadcasting/auth',
    withCredentials: true,
    authorizer: (channel, options) => ({
      authorize: (socketId, callback) => {
        fetch('/broadcasting/auth', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
          credentials: 'same-origin',
          body: JSON.stringify({ socket_id: socketId, channel_name: channel.name })
        })
          .then(r => r.json()).then(d => callback(false, d))
          .catch(err => callback(true, err));
      }
    })
  });

  (function () {
    const USER_ID = window.CURRENT_USER_ID ?? {{ auth()->id() ?? 'null' }};
    if (!USER_ID || !window.Echo) return;

    // نفس دالة الأدمن
    const renderNotif = (payload) => {
      // زِد العداد
      const badge = document.getElementById('alertsBadge');
      if (badge) {
        const n = parseInt((badge.textContent || '0').replace(/\D/g,'')) || 0;
        badge.textContent = String(n + 1);
      }

      // أضف عنصر داخل القائمة
      const menu = document.getElementById('alertsMenu');
      if (!menu) return;

      const item = document.createElement('a');
      item.className = 'dropdown-item d-flex align-items-center font-weight-bold';
      item.href = payload.url || '#';
      item.setAttribute('data-notif-id', payload.notification_id || '');
      item.setAttribute('data-read','0');
      item.setAttribute('data-url', "{{ route('supervisor.notifications.markAsRead', ['notification' => 0]) }}".replace(/0$/, payload.notification_id || ''));
      item.innerHTML = `
        <div class="mr-3">
          <div class="icon-circle ${payload.type==='attendance_submitted' ? 'bg-success' : 'bg-primary'}">
            <i class="fas ${payload.type==='attendance_submitted' ? 'fa-check' : 'fa-bell'} text-white"></i>
          </div>
        </div>
        <div>
          <div class="small text-gray-500">${payload.created_at ?? ''}</div>
          <span class="font-weight-bold">${payload.message || payload.title || 'إشعار جديد'}</span>
        </div>`;

      const header = menu.querySelector('.dropdown-header');
      (header ? header : menu).insertAdjacentElement('afterend', item);

      // قصّ القائمة على 5 فقط
      const items = menu.querySelectorAll('a.dropdown-item');
      for (let i = 5; i < items.length; i++) items[i].remove();
    };

    // 1) إشعارات Laravel الافتراضية (قناة App.Models.User.{id})
    Echo.private(`App.Models.User.${USER_ID}`)
      .notification((n) => {
        console.log('[Supervisor] notif (User model):', n);
        renderNotif(n);
      })
      .subscribed(() => console.log('[Supervisor] subscribed App.Models.User.' + USER_ID))
      .error(e => console.error('[Supervisor] User channel error', e));

    // 2) الحدث المخصص user.{id} باسم .notification.created
    Echo.private(`user.${USER_ID}`)
      .listen('.notification.created', (e) => {
        console.log('[Supervisor] custom notif user.{id}:', e);
        renderNotif(e);
      })
      .subscribed(() => console.log('[Supervisor] subscribed user.' + USER_ID))
      .error(e => console.error('[Supervisor] user.{id} error', e));

    // 3) (اختياري) محادثات لو عندك
    const convId =
      window.CONVERSATION_ID ||
      document.querySelector('[data-conv-id]')?.getAttribute('data-conv-id') ||
      (location.pathname.match(/\/chat\/(\d+)/) || [])[1];

    if (convId) {
      Echo.private(`conversation.${convId}`)
        .listen('.message.sent', (e) => {
          // أضف الرسالة لصندوق الشات...
        })
        .subscribed(() => console.log('[Supervisor] subscribed conversation.' + convId))
        .error(err => console.error('[Supervisor] conversation channel error:', err));
    }
  })();


</script>


<script>
  // Pusher.logToConsole = true; // فعّلها للتشخيص إذا حبيت

  (function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const USER_ID = window.CURRENT_USER_ID ?? {{ auth()->id() ?? 'null' }};

    // تهيئة Echo مرة واحدة فقط
    window.Echo = new Echo({
      broadcaster: 'pusher',
      key: '{{ config('broadcasting.connections.pusher.key') }}',
      cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
      forceTLS: true,
      authEndpoint: '/broadcasting/auth',
      withCredentials: true,
      authorizer: (channel) => ({
        authorize: (socketId, callback) => {
          fetch('/broadcasting/auth', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ socket_id: socketId, channel_name: channel.name })
          })
          .then(r => r.json()).then(d => callback(false, d))
          .catch(err => callback(true, err));
        }
      })
    });

    // 1) قناة إشعارات المشرف (اختياري)
    if (USER_ID) {
      window.Echo.private(`App.Models.User.${USER_ID}`)
        .notification((n) => {
          console.log('Supervisor notif:', n);
          // Toast بسيط
          const id = 'toastArea';
          let area = document.getElementById(id);
          if (!area) {
            area = document.createElement('div');
            area.id = id;
            area.className = 'toast-container position-fixed bottom-0 start-0 p-3';
            area.style.zIndex = 1080;
            document.body.appendChild(area);
          }
          const text = (n.message ?? '') + (n.title ? ' — ' + n.title : '');
          area.insertAdjacentHTML('beforeend', `
            <div class="toast align-items-center text-bg-success border-0 mb-2" role="alert">
              <div class="d-flex">
                <div class="toast-body">${text || 'إشعار جديد'}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
              </div>
            </div>`);
          new bootstrap.Toast(area.lastElementChild).show();
        });
    }


    const convId =
      window.CONVERSATION_ID ||
      document.querySelector('[data-conv-id]')?.getAttribute('data-conv-id');

    if (convId) {
      window.Echo.private(`conversation.${convId}`)
        // لاحظ النقطة، لأنك عامل broadcastAs('message.sent')
        .listen('.message.sent', (e) => {
          // أضف الرسالة مباشرة إلى #messages
          const box = document.getElementById('messages');
          if (!box) return;
          const div = document.createElement('div');
          div.className = 'mb-3';
          div.innerHTML = `
            <div class="font-weight-bold">${(e.user && e.user.name) ? e.user.name : 'مستخدم'}</div>
            <div>${e.body ?? ''}</div>
            <small class="text-muted">الآن</small>`;
          box.appendChild(div);
          box.scrollTop = box.scrollHeight;
        })
        .subscribed(() => console.log('Supervisor subscribed to conversation.' + convId))
        .error(err => console.error('Conversation channel error:', err));
    }

    // تشخيص سريع
    console.log('Echo state:', window.Echo?.connector?.pusher?.connection?.state);
  })();
</script>
<!-- === /Realtime === -->

    @yield('js')
    {{-- script Data Table --}}
     <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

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


</body>

</html>

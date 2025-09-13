{{-- <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title')</title>

    <!-- ===== CSS / Fonts ===== -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <!-- Theme -->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">

    @yield('css')

    <style>
body {
    font-family: 'Tajawal', sans-serif;
}
      .bg-gradient-green {
          background: linear-gradient(
           to bottom,
         #26B45A 30%,
         #2EB560 38%,
         #16A34A 53%,
         #116A32 100% );
        color: #4A4A4A;
         }
        .btn-primary{border:none;background-color:#8ebc3d;}
        .btn-primary:hover{background-color:#3caa35}
        .topbar .dropdown-list .dropdown-header{background-image:linear-gradient(135deg,#1ac31a,#125d0d);border:none;}
        .sidebar-heading{ text-transform:none; font-weight:700; font-size:.9rem; color:#4A4A4A; padding:.75rem 1rem; }
        a {color: #4A4A4A;  }
        a:hover {color: #323131;}
        .nav-link:hover{color: #323131;}
        /* RTL tweaks (بدون شرط Blade داخل <style>) */
        html[lang="ar"] body{direction:rtl; text-align:right;}
        html[lang="ar"] .topbar .dropdown .dropdown-menu{right:5%;}
        html[lang="ar"] .sidebar{padding:0}
        html[lang="ar"] .sidebar .nav-item .nav-link{text-align:right; color: #dadfdc}
        html[lang="ar"] .sidebar .nav-item .nav-link[data-toggle=collapse]::after{float:left; transform:rotate(180deg)}
        html[lang="ar"] .ml-auto, html[lang="ar"] .mx-auto{margin-left:unset!important; margin-right:auto!important;}
        @media (max-width:767px){
            html[lang="ar"] .sidebar .nav-item .collapse{ right:111px; }
        }


        .sidebar .nav-item .nav-link {
            color: #dadfdc;
        }

        .sidebar-heading{
            color: white;
        }
    </style>
</head>

<body id="page-top">
<div id="wrapper">

    <!-- ===== Sidebar ===== -->
    <ul class="navbar-nav bg-gradient-green sidebar accordion" id="accordionSidebar">

        <!-- Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.index') }}">
            <div class="sidebar-brand-icon rotate-n-15"></div>
            <div class="sidebar-brand-text mx-1" style="color: white">{{ \App\Models\Setting::get('site_name', 'Sabeel Alrashaad') }}</div>



        </a>

        <hr class="sidebar-divider my-0">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.index') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>{{ __('admin.dashboard') }}</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <!-- ===== الإدارة ===== -->
        <div class="sidebar-heading">{{ __('إدارة') }}</div>

        <!-- المراكز -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCenters" aria-expanded="false" aria-controls="collapseCenters">
                <i class="fas fa-building"></i>
                <span>{{ __('admin.centers') }}</span>
            </a>
            <div id="collapseCenters" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.centers.index') }}">{{ __('admin.center_list') }}</a>
                    <a class="collapse-item" href="{{ route('admin.centers.create') }}">{{ __('admin.add_center') }}</a>
                </div>
            </div>
        </li>

        <!-- المستخدمون -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                <i class="fas fa-users"></i>
                <span>{{ __('admin.usermanege') }}</span>
            </a>
            <div id="collapseUsers" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.users.index') }}">{{ __('admin.userslist') }}</a>
                    <a class="collapse-item" href="{{ route('admin.users.create') }}">{{ __('admin.addUser') }}</a>
                </div>
            </div>
        </li>

        <!-- الأدوار والصلاحيات (Placeholder) -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRoles" aria-expanded="false" aria-controls="collapseRoles">
                <i class="fas fa-user-shield"></i>
                <span>Roles & Permissions</span>
            </a>
            <div id="collapseRoles" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="#">{{ __('قائمة الأدوار') }}</a>
                    <a class="collapse-item" href="#">{{ __('إضافة دور') }}</a>
                </div>
            </div>
        </li>

        <!-- الإعدادات (Placeholder) -->
        <li class="nav-item">
            <a class="nav-link" href="{{route('admin.admin.settings')}}">
                <i class="fas fa-cogs"></i>
                <span>{{ __('الإعدادات') }}</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <!-- ===== التشغيل ===== -->
        <div class="sidebar-heading">{{ __('التشغيل') }}</div>

        <!-- المجموعات -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseGroups" aria-expanded="false" aria-controls="collapseGroups">
                <i class="fas fa-layer-group"></i>
                <span>{{ __('admin.groups') }}</span>
            </a>
            <div id="collapseGroups" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.groups.index') }}">{{ __('admin.group_list') }}</a>
                    <a class="collapse-item" href="{{ route('admin.groups.create') }}">{{ __('admin.add_group') }}</a>
                </div>
            </div>
        </li>

        <!-- تسجيل الطلاب -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudents" aria-expanded="false" aria-controls="collapseStudents">
                <i class="fas fa-user-plus"></i>
                <span>{{ __('admin.students') }}</span>
            </a>
            <div id="collapseStudents" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.enrollments.index') }}">{{ __('admin.student_list') }}</a>
                </div>
            </div>
        </li>

        <!-- الحضور -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance" aria-expanded="false" aria-controls="collapseAttendance">
                <i class="fas fa-calendar-check"></i>
                <span>{{ __('admin.attendance') }}</span>
            </a>
            <div id="collapseAttendance" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.attendances.index') }}">{{ __('admin.attendance_log') }}</a>
                </div>
            </div>
        </li>

        <!-- التسميع -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTasmie" aria-expanded="false" aria-controls="collapseTasmie">
                <i class="fas fa-book-reader"></i>
                <span>{{ __('admin.tasmie') }}</span>
            </a>
            <div id="collapseTasmie" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.memorizations.index') }}">{{ __('admin.tasmie_list') }}</a>
                    <a class="collapse-item" href="{{ route('admin.memorizations.create') }}">{{ __('admin.add_tasmie') }}</a>
                </div>
            </div>
        </li>

        <!-- المراجعة -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReview" aria-expanded="false" aria-controls="collapseReview">
                <i class="fas fa-repeat"></i>
                <span>{{ __('admin.review') }}</span>
            </a>
            <div id="collapseReview" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('admin.revisions.index') }}">{{ __('admin.review_schedule') }}</a>
                    <a class="collapse-item" href="{{ route('admin.revisions.create') }}">{{ __('admin.review_add') }}</a>
                </div>
            </div>
        </li>

        <!-- التقييمات -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseEvaluation" aria-expanded="false" aria-controls="collapseEvaluation">
                <i class="fas fa-star"></i>
                <span>{{ __('admin.evaluation') }}</span>
            </a>
            <div id="collapseEvaluation" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="#">{{ __('admin.evaluation_results') }}</a>
                </div>
            </div>
        </li>

        <hr class="sidebar-divider">

        <!-- ===== الاتصال ===== -->
        <div class="sidebar-heading">{{ __('الاتصال') }}</div>

        <!-- الاجتماعات عن بُعد (Placeholder) -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-video"></i>
                <span>{{ __('اجتماعات عن بُعد') }}</span>
            </a>
        </li>

        <!-- الإشعارات -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNotifications" aria-expanded="false" aria-controls="collapseNotifications">
                <i class="fas fa-bell"></i>
                <span>{{ __('admin.notifications') }}</span>
            </a>
            <div id="collapseNotifications" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="#">{{ __('admin.notification_box') }}</a>
                </div>
            </div>
        </li>

        <hr class="sidebar-divider">

        <!-- ===== التقارير ===== -->
        <div class="sidebar-heading">{{ __('التقارير') }}</div>

        <!-- تقارير عامة (Placeholder) -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-chart-bar"></i>
                <span>{{ __('تقارير وإحصاءات') }}</span>
            </a>
        </li>

        <!-- سجل النشاط (Placeholder) -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-clipboard-list"></i>
                <span>{{ __('سجل النشاط') }}</span>
            </a>
        </li>

        <!-- Toggler -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle" style="opacity: 0.5"></button>
        </div>
    </ul>
    <!-- /Sidebar -->

    <!-- ===== Content Wrapper ===== -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">

                    <!-- Language Switcher -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-globe fa-fw"></i>
                            <span class="badge badge-dark badge-counter">{{ app()->getLocale() }}</span>
                        </a>
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="languageDropdown">
                            <h6 class="dropdown-header">اختر اللغة / Choose Language</h6>
                            @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <a class="dropdown-item d-flex align-items-center" rel="alternate" hreflang="{{ $localeCode }}"
                                   href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                    <div class="mr-2"><i class="fas fa-language text-info"></i></div>
                                    <div><span class="font-weight-bold">{{ $properties['native'] }}</span></div>
                                </a>
                            @endforeach
                            <a class="dropdown-item text-center small text-gray-500" href="#">X</a>
                        </div>
                    </li>

                    <!-- Alerts -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-bell fa-fw"></i>
                            <span class="badge badge-danger badge-counter">3+</span>
                        </a>
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">Alerts Center</h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="mr-3"><div class="icon-circle bg-primary"><i class="fas fa-file-alt text-white"></i></div></div>
                                <div><div class="small text-gray-500">December 12, 2019</div><span class="font-weight-bold">A new monthly report is ready to download!</span></div>
                            </a>
                        </div>
                    </li>

                    <!-- User -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold">{{ $admin->name ?? 'Admin' }}</span>
                            @php
                                $src = isset($admin) && $admin->image ? asset('images/'.$admin->image->path)
                                     : 'https://ui-avatars.com/api/?background=random&name='.urlencode($admin->name ?? 'Admin').'&size=40';
                            @endphp
                            <img class="img-profile rounded-circle shadow-sm"
                                 style="width:40px;height:40px;object-fit:cover;border:2px solid #f8f9fc;"
                                 src="{{ $src }}" alt="{{ $admin->name ?? 'Admin' }}">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in py-0" aria-labelledby="userDropdown">
                            <div class="dropdown-header bg-primary text-white">
                                <h6 class="m-0 font-weight-bold">{{ $admin->name ?? 'Admin' }}</h6>
                                <small class="text-white-50">{{ $admin->email ?? 'Administrator' }}</small>
                            </div>
                            <div class="dropdown-divider m-0"></div>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.profile') }}">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i><span>Profile</span>
                                <span class="badge badge-primary ml-auto">New</span>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-info"></i><span>Settings</span></a>
                            <a class="dropdown-item d-flex align-items-center" href="#"><i class="fas fa-list fa-sm fa-fw mr-2 text-warning"></i><span>Activity Log</span></a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="dropdown-item d-flex align-items-center" type="submit">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i><span>{{ __('admin.out') }}</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- /Topbar -->

            <!-- ===== Page Content ===== -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2020</span>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Scroll to Top -->
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

<!-- ===== JS (رتيب مضبوط) ===== -->
<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

<!-- DataTables (بدون تكرار jQuery) -->
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

@yield('js')

<script>
(function () {
    // تهيئة DataTables عند الحاجة
    var lang = '{{ app()->getLocale() }}';
    var languageOptions = (lang === 'ar')
        ? {
            info: "عرض _START_ إلى _END_ من إجمالي _TOTAL_ سجل",
            search: "بحث:",
            lengthMenu: "عرض _MENU_ سجل",
            paginate: { next: "التالي", previous: "السابق" }
        }
        : {
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            search: "Search:",
            lengthMenu: "Show _MENU_ records",
            paginate: { next: "Next", previous: "Previous" }
        };

    if (window.jQuery && $('#datatable').length) {
        $('#datatable').DataTable({
            pagingType: "simple_numbers",
            language: languageOptions,
            ordering: false
        });
    }

    // تمييز الرابط النشِط في القائمة الجانبية (بناءً على الـURL)
    var current = window.location.href.replace(/\/+$/, '');
    $('.sidebar a.collapse-item, .sidebar a.nav-link').each(function(){
        var link = this.href ? this.href.replace(/\/+$/, '') : '';
        if (link && current.indexOf(link) !== -1) {
            $(this).addClass('active');
            var parent = $(this).closest('.collapse');
            if (parent.length){ parent.addClass('show'); }
        }
    });
})();
</script>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title')</title>

    <!-- ===== CSS / Fonts ===== -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <!-- Theme -->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">

    @yield('css')

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }

        .bg-gradient-green {
            background: linear-gradient(to bottom,
                    #26B45A 30%,
                    #2EB560 38%,
                    #16A34A 53%,
                    #116A32 100%);
            color: white;
        }

        .btn-primary {
            border: none;
            background-color: #16A34A;
        }

        .btn-primary:hover {
            background-color: #3caa35
        }

        .topbar .dropdown-list .dropdown-header {
            background-image: linear-gradient(135deg, #1ac31a, #125d0d);
            border: none;
        }

        .sidebar-heading {
            text-transform: none;
            font-weight: 700;
            font-size: .9rem;
            color: white;
            padding: .75rem 1rem;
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

        .collapse-item {
            color: white !important;
        }

        .collapse-item:hover {
            background-color: rgba(255, 255, 255, 0.15) !important;
        }

        .sidebar .collapse-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
        }

        .sidebar .nav-link.active {
            color: white !important;
        }
        .sidebar .nav-item img {
         width: 26px;
         height: 26px;
         margin-left: 10px;
         margin-right: 10px;
           }

        html[lang="ar"] body {
            direction: rtl;
            text-align: right;
        }

        html[lang="ar"] .topbar .dropdown .dropdown-menu {
            right: 5%;
        }

        html[lang="ar"] .sidebar {
            padding: 0
        }

        html[lang="ar"] .sidebar .nav-item .nav-link {
            text-align: right;
        }

        html[lang="ar"] .sidebar .nav-item .nav-link[data-toggle=collapse]::after {
            float: left;
            transform: rotate(180deg)
        }

        html[lang="ar"] .ml-auto,
        html[lang="ar"] .mx-auto {
            margin-left: unset !important;
            margin-right: auto !important;
        }

        @media (max-width:767px) {
            html[lang="ar"] .sidebar .nav-item .collapse {
                right: 111px;
            }
        }
    </style>
</head>

<body id="page-top">



    <script>
        window.CURRENT_USER_ID = {{ auth()->id() }};
    </script>


    <div id="wrapper">

        <!-- ===== Sidebar ===== -->
        <ul class="navbar-nav bg-gradient-green sidebar accordion" id="accordionSidebar">


            <!-- Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.index') }}">
                <div class="sidebar-brand-icon"><img src="{{ asset('assets/icon/quran.png') }}" alt="site icon"
                        width="50" height="50"></div>
                <div class="sidebar-brand-text mx-3 fs-4 fw-bold"">{{ \App\Models\Setting::get('site_name', 'سبيل الرشاد') }}
                </div>

            </a>






            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.index') }}">
                    <img src="{{ asset('assets/icon/speedometer.png') }}" alt="Dashboard icon">
                    <span>{{ __('admin.dashboard') }}</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <!-- ===== الإدارة ===== -->
            <div class="sidebar-heading">{{ __('إدارة') }}</div>


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCenters"
                    aria-expanded="false" aria-controls="collapseCenters">
                    <img src="{{ asset('assets/icon/building.png') }}" alt="site icon" width="26" height="26">
                    <span>{{ __('admin.channels') }}</span>
                </a>
                <div id="collapseCenters" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.channel.index') }}">{{ __('admin.channel_list') }}</a>
                    </div>
                </div>
            </li>

            <!-- المراكز -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCenters"
                    aria-expanded="false" aria-controls="collapseCenters">
                    <img src="{{ asset('assets/icon/nabawi-mosque.png') }}" alt="centers icon">
                    <span>{{ __('admin.centers') }}</span>
                </a>
                <div id="collapseCenters" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.centers.index') }}">{{ __('admin.center_list') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.centers.create') }}">{{ __('admin.add_center') }}</a>
                    </div>
                </div>
            </li>

            <!-- المستخدمون -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers"
                    aria-expanded="false" aria-controls="collapseUsers">
                    <img src="{{ asset('assets/icon/profile.png') }}" alt="users icon">

                    <span>{{ __('admin.usermanege') }}</span>
                </a>
                <div id="collapseUsers" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.users.index') }}">{{ __('admin.userslist') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.users.create') }}">{{ __('admin.addUser') }}</a>
                    </div>
                </div>
            </li>

            <!-- الأدوار والصلاحيات (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRoles"
                    aria-expanded="false" aria-controls="collapseRoles">
                    <img src="{{ asset('assets/icon/key.png') }}" alt="roles icon">
                    <span>Roles & Permissions</span>
                </a>
                <div id="collapseRoles" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item" href="#">{{ __('قائمة الأدوار') }}</a>
                        <a class="collapse-item" href="#">{{ __('إضافة دور') }}</a>
                    </div>
                </div>
            </li>

            <!-- الإعدادات (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.admin.settings') }}">
                <img src="{{ asset('assets/icon/settings.png') }}" alt="settings icon">
                    <span>{{ __('الإعدادات') }}</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <!-- ===== التشغيل ===== -->
            <div class="sidebar-heading">{{ __('التشغيل') }}</div>

            <!-- المجموعات -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseGroups"
                    aria-expanded="false" aria-controls="collapseGroups">
                    <img src="{{ asset('assets/icon/people.png') }}" alt="groups icon">
                    <span>{{ __('admin.groups') }}</span>
                </a>
                <div id="collapseGroups" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.groups.index') }}">{{ __('admin.group_list') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.groups.create') }}">{{ __('admin.add_group') }}</a>
                    </div>
                </div>
            </li>

            <!-- تسجيل الطلاب -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudents"
                    aria-expanded="false" aria-controls="collapseStudents">
                    <img src="{{ asset('assets/icon/add-user.png') }}" alt="Registration icon">
                    <span>{{ __('admin.students') }}</span>
                </a>
                <div id="collapseStudents" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.enrollments.index') }}">{{ __('admin.student_list') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.enrollments.create') }}">{{ __('admin.add_student') }}</a>
                    </div>
                </div>
            </li>

            <!-- الحضور -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseAttendance" aria-expanded="false" aria-controls="collapseAttendance">
                    <img src="{{ asset('assets/icon/attendant-list.png') }}" alt="attendant icon">
                    <span>{{ __('admin.attendance') }}</span>
                </a>
                <div id="collapseAttendance" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.attendances.index') }}">{{ __('admin.attendance_log') }}</a>
                    </div>
                </div>
            </li>

            <!-- التسميع -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTasmie"
                    aria-expanded="false" aria-controls="collapseTasmie">
                    <img src="{{ asset('assets/icon/quran2.png') }}" alt="tasmi icon">
                    <span>{{ __('admin.tasmie') }}</span>
                </a>
                <div id="collapseTasmie" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.memorizations.index') }}">{{ __('admin.tasmie_list') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.memorizations.create') }}">{{ __('admin.add_tasmie') }}</a>
                    </div>
                </div>
            </li>

            <!-- المراجعة -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReview"
                    aria-expanded="false" aria-controls="collapseReview">
                    <img src="{{ asset('assets/icon/documents.png') }}" alt="review icon">
                    <span>{{ __('admin.review') }}</span>
                </a>
                <div id="collapseReview" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.revisions.index') }}">{{ __('admin.review_schedule') }}</a>
                        <a class="collapse-item"
                            href="{{ route('admin.revisions.create') }}">{{ __('admin.review_add') }}</a>
                    </div>
                </div>
            </li>

            <!-- التقييمات -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseEvaluation" aria-expanded="false" aria-controls="collapseEvaluation">
                    <img src="{{ asset('assets/icon/star.png') }}" alt="star icon">
                    <span>{{ __('admin.evaluation') }}</span>
                </a>
                <div id="collapseEvaluation" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item" href="#">{{ __('admin.evaluation_results') }}</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <!-- ===== الاتصال ===== -->
            <div class="sidebar-heading">{{ __('الاتصال') }}</div>

            <!-- الاجتماعات عن بُعد (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <img src="{{ asset('assets/icon/camcorder.png') }}" alt="meeting icon">
                    <span>{{ __('اجتماعات عن بُعد') }}</span>
                </a>
            </li>

            <!-- الإشعارات -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseNotifications" aria-expanded="false" aria-controls="collapseNotifications">
                    <img src="{{ asset('assets/icon/bell.png') }}" alt="Notifications icon">
                    <span>{{ __('admin.notifications') }}</span>
                </a>
                <div id="collapseNotifications" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item" href="#">{{ __('admin.notification_box') }}</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <!-- ===== التقارير ===== -->
            <div class="sidebar-heading">{{ __('التقارير') }}</div>

            <!-- تقارير عامة (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                  <img src="{{ asset('assets/icon/chart.png') }}" alt="chart icon">
                    <span>{{ __('تقارير وإحصاءات') }}</span>
                </a>
            </li>

            <!-- سجل النشاط (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="#">
               <img src="{{ asset('assets/icon/activity.png') }}" alt="activity icon">
                    <span>{{ __('سجل النشاط') }}</span>
                </a>
            </li>

            <!-- Toggler -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle" style="opacity: 0.5"></button>
            </div>
        </ul>
        <!-- /Sidebar -->

        <!-- ===== Content Wrapper ===== -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">

                        <!-- Language Switcher -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"
                                data-toggle="dropdown">
                                <i class="fas fa-globe fa-fw"></i>
                                <span class="badge badge-dark badge-counter">{{ app()->getLocale() }}</span>
                            </a>
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="languageDropdown">
                                <h6 class="dropdown-header">اختر اللغة / Choose Language</h6>
                                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                    <a class="dropdown-item d-flex align-items-center" rel="alternate"
                                        hreflang="{{ $localeCode }}"
                                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        <div class="mr-2"><i class="fas fa-language text-info"></i></div>
                                        <div><span class="font-weight-bold">{{ $properties['native'] }}</span></div>
                                    </a>
                                @endforeach
                                <a class="dropdown-item text-center small text-gray-500" href="#">X</a>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('admin.chat.index') }}">
                                {{-- بدّل prefix حسب اللوحة --}}
                                <img src="{{ asset('assets/icon/chat.png') }}" alt="site icon" width="26" height="26">
                                @if (($chat_unread ?? 0) > 0)
                                    <span class="badge badge-danger badge-counter">{{ $chat_unread }}</span>
                                @endif
                            </a>
                        </li>

                        <!-- Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown">
                                <img src="{{ asset('assets/icon/bell-2.png') }}" alt="site icon" width="26" height="26">
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">Alerts Center</h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary"><i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div><span
                                            class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                            </div>
                        </li>

                        <!-- User -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                id="userDropdown" role="button" data-toggle="dropdown">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold">{{ $admin->name ?? 'Admin' }}</span>
                                @php
                                    $src =
                                        isset($admin) && $admin->image
                                            ? asset('images/' . $admin->image->path)
                                            : 'https://ui-avatars.com/api/?background=random&name=' .
                                                urlencode($admin->name ?? 'Admin') .
                                                '&size=40';
                                @endphp
                                <img class="img-profile rounded-circle shadow-sm"
                                    style="width:40px;height:40px;object-fit:cover;border:2px solid #f8f9fc;"
                                    src="{{ $src }}" alt="{{ $admin->name ?? 'Admin' }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in py-0"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-header bg-primary text-white">
                                    <h6 class="m-0 font-weight-bold">{{ $admin->name ?? 'Admin' }}</h6>
                                    <small class="text-white-50">{{ $admin->email ?? 'Administrator' }}</small>
                                </div>
                                <div class="dropdown-divider m-0"></div>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('admin.profile') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i><span>Profile</span>
                                    <span class="badge badge-primary ml-auto">New</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#"><i
                                        class="fas fa-cogs fa-sm fa-fw mr-2 text-info"></i><span>Settings</span></a>
                                <a class="dropdown-item d-flex align-items-center" href="#"><i
                                        class="fas fa-list fa-sm fa-fw mr-2 text-warning"></i><span>Activity
                                        Log</span></a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button class="dropdown-item d-flex align-items-center" type="submit">
                                        <i
                                            class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i><span>{{ __('admin.out') }}</span>
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- /Topbar -->

                <!-- ===== Page Content ===== -->
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Sabeel Alrashaad {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <!-- ===== JS (رتيب مضبوط) ===== -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <!-- DataTables (بدون تكرار jQuery) -->
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

    @yield('js')

    <script>
        (function() {
            // تهيئة DataTables عند الحاجة
            var lang = '{{ app()->getLocale() }}';
            var languageOptions = (lang === 'ar') ? {
                info: "عرض START إلى END من إجمالي TOTAL سجل",
                search: "بحث:",
                lengthMenu: "عرض MENU سجل",
                paginate: {
                    next: "التالي",
                    previous: "السابق"
                }
            } : {
                info: "Showing START to END of TOTAL entries",
                search: "Search:",
                lengthMenu: "Show MENU records",
                paginate: {
                    next: "Next",
                    previous: "Previous"
                }
            };

            if (window.jQuery && $('#datatable').length) {
                $('#datatable').DataTable({
                    pagingType: "simple_numbers",
                    language: languageOptions,
                    ordering: false
                });
            }

            // تمييز الرابط النشِط في القائمة الجانبية (بناءً على الـURL)
            var current = window.location.href.replace(/\/+$/, '');
            $('.sidebar a.collapse-item, .sidebar a.nav-link').each(function() {
                var link = this.href ? this.href.replace(/\/+$/, '') : '';
                if (link && current === link) {
                    $(this).addClass('active');
                    var parent = $(this).closest('.collapse');
                    if (parent.length) {
                        parent.addClass('show');
                    }
                }
            });
        })();
    </script>












    {{-- مفاتيح Pusher من .env عبر config --}}
    <script>
        window.CURRENT_USER_ID = {{ auth()->id() ?? 'null' }};
    </script>

    <script src="https://cdn.jsdelivr.net/npm/pusher-js@7.6.0/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.1/dist/echo.iife.js"></script>

    <script>
        // تهيئة Echo مع Pusher Cloud
        window.Echo = new window.Echo({
            broadcaster: 'pusher',
            key: "{{ config('broadcasting.connections.pusher.key') }}",
            cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
            forceTLS: true,
            authEndpoint: '/broadcasting/auth',
            withCredentials: true,
        });

        // الاستماع لقناة إشعارات المستخدم الخاصة
        if (window.CURRENT_USER_ID) {
            window.Echo.private(`App.Models.User.${window.CURRENT_USER_ID}`)
                .listen('TestPing', (e) => {
                    console.log('✅ وصل البث من TestPing:', e);
                });
        } else {
            console.warn('لم يتم تعريف CURRENT_USER_ID (تأكد أنك مسجل دخول).');
        }
    </script>

</body>

</html>

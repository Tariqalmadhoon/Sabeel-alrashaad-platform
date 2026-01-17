<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- أضِف هذا --}}


    <title>@yield('title')</title>

    <!-- ===== CSS / Fonts ===== -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Theme -->
    {{-- <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet"> --}}
<link href="{{ asset('assets/css/sb-admin-2.css') }}?v={{ filemtime(public_path('assets/css/sb-admin-2.css')) }}" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">

    @yield('css')

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }

        :root {
            --admin-green: #059669;
            --admin-green-rgb: 5, 150, 105;
            --bs-success: var(--admin-green);
            --bs-success-rgb: var(--admin-green-rgb);
        }

        .bg-gradient-green {
            background: linear-gradient(to bottom,
                    var(--admin-green) 0%,
                    var(--admin-green) 100%);
            color: white;
        }

        .btn-sussues {
            color: white;
            background-color: var(--admin-green);
        }

        .btn-sussues:hover {
            color: white;
            background-color: var(--admin-green);
            opacity: 0.92;
        }

        .topbar .dropdown-list .dropdown-header {
            background-image: linear-gradient(135deg, var(--admin-green), var(--admin-green));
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
table tbody tr:hover {
            background: linear-gradient(to right,
                    rgba(var(--admin-green-rgb), 0.08),
                    rgba(var(--admin-green-rgb), 0.08));
            transition: background 0.3s ease-in-out;
        }

        .table th {
            background-color: var(--admin-green) !important;
            color: white;
            border-radius: 5px
        }

        .badge-time {
            font-size: 0.85rem;
            padding: 0.4em 0.6em;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }
        .btn-success{
            background-color: var(--admin-green);
        }

        .text-success,
        .text-green {
            color: var(--admin-green) !important;
        }

        .bg-success,
        .badge-success,
        .border-success,
        .btn-success,
        .btn-success:focus,
        .btn-success:active,
        .btn-success:hover {
            background-color: var(--admin-green) !important;
            border-color: var(--admin-green) !important;
        }

        .btn-success:hover {
            opacity: 0.92;
        }

        .btn-outline-success {
            color: var(--admin-green) !important;
            border-color: var(--admin-green) !important;
        }

        .btn-outline-success:hover,
        .btn-outline-success:focus,
        .btn-outline-success:active {
            background-color: var(--admin-green) !important;
            border-color: var(--admin-green) !important;
            color: #fff !important;
        }

        .badge.bg-success,
        .badge-success {
            background-color: var(--admin-green) !important;
        }
        html[lang="ar"] body {
            direction: rtl;
            text-align: right;
        }

        /* الجوال (هواتف) */
        @media (max-width: 575.98px) {

            html[lang="ar"] .topbar .dropdown .dropdown-menu,
            html[lang="ar"] .topbar .dropdown .dropdown-menu[data-bs-popper] {
                right: 5%;
                left: auto;
                /* مهم في RTL */
            }
        }

        /* الوضع الطبيعي (أكبر من الجوال) */
        @media (min-width: 576px) {

            html[lang="ar"] .topbar .dropdown .dropdown-menu,
            html[lang="ar"] .topbar .dropdown .dropdown-menu[data-bs-popper] {
                right: -320px;
                left: auto;
            }
        }



        html[lang="ar"] .sidebar {
            padding: 0
        }

        html[lang="ar"] .sidebar .nav-item .nav-link {
            text-align: right;
            color: white;
        }

        html[lang="ar"] .sidebar .nav-item .nav-link:hover {

            color: rgba(255, 255, 255, 0.653);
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




        /* إشعار غير مقروء = أغمق وخلفية فاتحة */
        #alertsMenu a.notif-unread {
            background-color: #f8f9fc;
            color: #111;
            font-weight: 700;
        }

        #alertsMenu a.notif-unread:hover {
            background-color: #eef2f7;
        }

        /* إشعار مقروء = أفتح */
        #alertsMenu a.notif-read {
            background-color: transparent;
            color: #555;
            font-weight: 400;
        }

        #alertsMenu a.notif-read:hover {
            background-color: #f1f3f5;
        }


        /*chat*/



        .chat-indicator {
            position: absolute;
            top: 26px;
            right: 10px;
            /* بدّل left/right حسب مكان الأيقونة و RTL */
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: var(--admin-green);
            box-shadow: 0 0 0 0 rgba(var(--admin-green-rgb), 0.7);
            animation: chatPulse 1.8s ease-out infinite, chatGlow 2.2s ease-in-out infinite;
        }

        @keyframes chatPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(var(--admin-green-rgb), .55)
            }

            70% {
                box-shadow: 0 0 0 10px rgba(var(--admin-green-rgb), 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(var(--admin-green-rgb), 0)
            }
        }

        @keyframes chatGlow {

            0%,
            100% {
                filter: drop-shadow(0 0 0 rgba(var(--admin-green-rgb), 0))
            }

            50% {
                filter: drop-shadow(0 0 6px rgba(22, 163, 74, .8))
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
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('front.index2') }}">
                <div class="sidebar-brand-icon"><img src="{{ asset('assets/icon/quran.png') }}" alt="site icon"
                        width="50" height="50"></div>
                <div class="sidebar-brand-text mx-3 fs-4 fw-bold"">
                    {{ \App\Models\Setting::get('site_name', 'سبيل الرشاد') }}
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

            <!-- =====  إدارة القنوات===== -->
            <div class="sidebar-heading">{{ __('إدارة') }}</div>


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseChannel"
                    aria-expanded="false" aria-controls="collapseChannel">
                    <img src="{{ asset('assets/icon/system.png') }}" alt="site icon">
                    <span>{{ __('admin.channels') }}</span>
                </a>
                <div id="collapseChannel" class="collapse" data-parent="#accordionSidebar">
                    <div class=" py-2 collapse-inner rounded">
                        <a class="collapse-item"
                            href="{{ route('admin.channel.index') }}">{{ __('admin.channel_list') }}</a>

                               <a class="collapse-item"
                            href="{{ route('admin.channel_requests.index') }}">{{ __('admin.channel_list_requests') }}</a>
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



            <!-- الأدوار والصلاحيات (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRoles"
                    aria-expanded="false" aria-controls="collapseRoles">
                    <img src="{{ asset('assets/icon/key.png') }}" alt="roles icon">
                    <span>الأدوار والصلاحيات</span>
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
                        <a class="collapse-item" href="{{ route('admin.featured_nominations.index') }}">الطلاب
                            المتميزون</a>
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
                        <a class="collapse-item" href="{{route('admin.evaluation.index')}}">{{ __('admin.evaluation_results') }}</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <!-- ===== الاتصال ===== -->
            <div class="sidebar-heading">{{ __('الاتصال') }}</div>

            <!-- الاجتماعات عن بُعد (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.admin.remoteSession') }}">
                    <img src="{{ asset('assets/icon/camcorder.png') }}" alt="meeting icon">
                    <span>{{ __('اجتماعات عن بُعد') }}</span>
                </a>
            </li>


            <hr class="sidebar-divider">

            <!-- ===== التقارير ===== -->
            <div class="sidebar-heading">{{ __('التقارير') }}</div>

            <!-- تقارير عامة (Placeholder) -->
            <li class="nav-item">
                <a class="nav-link" href="{{route('admin.reports.index')}}">
                    <img src="{{ asset('assets/icon/chart.png') }}" alt="chart icon">
                    <span>{{ __('تقارير وإحصاءات') }}</span>
                </a>
            </li>



            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                    href="{{ route('admin.news.index') }}">
                    <img src="{{ asset('assets/icon/newspaper white.png') }}" alt="chart icon">
                    <span>آخر الأخبار</span>
                </a>
            </li>







            <!-- سجل النشاط (Placeholder) -->
            {{-- <li class="nav-item">
                <a class="nav-link" href="#">
                    <img src="{{ asset('assets/icon/activity.png') }}" alt="activity icon">
                    <span>{{ __('سجل النشاط') }}</span>
                </a>
            </li> --}}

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
                                <img src="{{ asset('assets/icon/chat.png') }}" alt="site icon" width="26"
                                    height="26">
                                @if (($chat_unread ?? 0) > 0)
                                    {{-- <span class="badge badge-danger badge-counter">{{ $chat_unread }}</span> --}}

                                    <span id="chatIndicator" class="chat-indicator" aria-label="رسائل جديدة"
                                        title="رسائل جديدة"></span>
                                @endif
                            </a>
                        </li>

                        <!-- Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown">
                                <img src="{{ asset('assets/icon/bell-2.png') }}" alt="bell" width="26"
                                    height="26">
                                <span id="alertsBadge"
                                    class="badge badge-danger badge-counter" >{{ $unreadAdmin ?? 0 }}</span>
                            </a>

                            <div id="alertsMenu"
                                class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown" style="min-width:22rem;">
                                <h6 class="dropdown-header">Alerts Center</h6>
                                {{-- داخل #alertsMenu --}}
                                @php $list = ($adminNotifList ?? collect())->take(5); @endphp
                                @forelse($list as $n)
                                    <a class="dropdown-item d-flex align-items-center {{ $n->read ? '' : 'font-weight-bold' }}"
                                        href="{{route('admin.featured_nominations.index')}}" data-notif-id="{{ $n->id }}"
                                        data-read="{{ $n->read ? '1' : '0' }}"
                                        data-url="{{ route('admin.notifications.read', $n) }}">
                                        <div class="mr-3">
                                            <div
                                                class="icon-circle {{ $n->type === 'featured_nomination_submitted' ? 'bg-success' : 'bg-primary' }}">
                                                <i
                                                    class="fas {{ $n->type === 'featured_nomination_submitted' ? 'fa-star' : 'fa-bell' }} text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-gray-500">
                                                {{ optional($n->created_at)->toDateTimeString() }}</div>
                                            <span
                                                class="font-weight-bold">{{ $n->message ?? ($n->title ?? 'إشعار جديد') }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-3 py-2 text-muted small">لا توجد إشعارات بعد.</div>
                                @endforelse


                                <div class="dropdown-divider"></div>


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
                                aria-labelledby="userDropdown" style="right:-50px">
                                <div class="dropdown-header  text-white" style="background-color: var(--admin-green)">
                                    <h6 class="m-0 font-weight-bold">{{ $admin->name ?? 'Admin' }}</h6>
                                    <small class="text-white-50">{{ $admin->email ?? 'Administrator' }}</small>
                                </div>
                                <div class="dropdown-divider m-0"></div>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('admin.profile') }}">
                                    <img src="{{ asset('assets/icon/profile blak.png') }}" alt="exit icon" width="20" height="20" style="margin-left: 8px"><span>Profile</span>
                                    <span class="badge  ml-auto"
                                        style="background-color: var(--admin-green); color:#f8f9fc;">New</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="{{route('admin.admin.settings')}}"><img src="{{ asset('assets/icon/settingsblack.png') }}" alt="exit icon" width="20" height="20" style="margin-left: 8px">Settings</span></a>
                                <a class="dropdown-item d-flex align-items-center" href="#"><span><img src="{{ asset('assets/icon/Activitylog.png') }}" alt="chart icon"width="20" height="20" style="margin-left: 8px">Activity
                                        Log</span></a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button class="dropdown-item d-flex align-items-center" type="submit">
                                        <img src="{{ asset('assets/icon/exit.png') }}" alt="exit icon" width="20" height="20" style="margin-left: 8px"><span>{{ __('admin.out') }}</span>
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


    <script>
        (function() {
            const menu = document.getElementById('alertsMenu');
            const badge = document.getElementById('alertsBadge');
            const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

            if (!menu) return;

            const setBadge = (n) => {
                if (badge) badge.textContent = String(Math.max(0, parseInt(n || 0, 10)));
            };
            const decBadge = () => setBadge((parseInt(badge?.textContent || '0', 10) - 1));
            const markDomRead = (a) => {
                a.dataset.read = '1';
                a.classList.remove('font-weight-bold');
            };

            menu.addEventListener('click', async (ev) => {
                const a = ev.target.closest('a.dropdown-item[data-notif-id]');
                if (!a) return;
                if (a.dataset.read === '1') return; // مقروء مسبقًا

                ev.preventDefault();
                const url = a.dataset.url; // ⚠️ مهم: يجي من Blade: route('admin.notifications.read', $n)
                if (!url) {
                    markDomRead(a);
                    decBadge();
                    return;
                }

                try {
                    const resp = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({})
                    });
                    const data = await resp.json();
                    if (data?.ok) {
                        markDomRead(a);
                        if (typeof data.unread !== 'undefined') setBadge(data.unread);
                        else decBadge();
                    } else {
                        // فشل منطقي — عامله محليًا
                        markDomRead(a);
                        decBadge();
                    }
                } catch (e) {
                    // فشل شبكة — عامله محليًا
                    markDomRead(a);
                    decBadge();
                }
            });
        })();
    </script>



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
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': CSRF
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                socket_id: socketId,
                                channel_name: channel.name
                            })
                        })
                        .then(r => r.json()).then(d => callback(false, d))
                        .catch(err => callback(true, err));
                }
            })
        });

        (function() {
            const USER_ID =
                window.CURRENT_USER_ID ??
                {{ auth()->id() ?? 'null' }};

            if (!USER_ID || !window.Echo) return;

            // مُعالج بسيط لتحديث شارة/قائمة التنبيهات (إن وُجدت)
            const renderNotif = (payload) => {
                const badge = document.getElementById('alertsBadge');
                if (badge) {
                    const n = parseInt(badge.textContent.replace(/\D/g, '')) || 0;
                    badge.textContent = String(n + 1);
                }
                const menu = document.getElementById('alertsMenu');
                if (!menu) return;
                const item = document.createElement('a');
                item.className = 'dropdown-item d-flex align-items-center';
                item.href = payload.url || '#';
                item.innerHTML = `
        <div class="mr-3">
          <div class="icon-circle ${payload.type==='featured_nomination_submitted' ? 'bg-success' : 'bg-primary'}">
            <i class="fas ${payload.type==='featured_nomination_submitted' ? 'fa-star' : 'fa-bell'} text-white"></i>
          </div>
        </div>
        <div>
          <div class="small text-gray-500">${payload.created_at ?? ''}</div>
          <span class="font-weight-bold">${payload.message || payload.title || 'إشعار جديد'}</span>
        </div>`;
                const header = menu.querySelector('.dropdown-header');
                (header ? header : menu).insertAdjacentElement('afterend', item);
                const items = menu.querySelectorAll('a.dropdown-item');
                for (let i = 5; i < items.length; i++) items[i].remove();
            };

            // 1) إشعارات لارفيل الافتراضية (كل شيء User)
            Echo.private(`App.Models.User.${USER_ID}`)
                .notification((n) => {
                    console.log('[Admin] notif (User model):', n);
                    renderNotif(n);
                })
                .subscribed(() => console.log('[Admin] subscribed App.Models.User.' + USER_ID))
                .error(e => console.error('[Admin] User channel error', e));

            // 2) لو عندك حدث مخصص يبث على user.{id} باسم notification.created (اختياري)
            Echo.private(`user.${USER_ID}`)
                .listen('.notification.created', (e) => {
                    console.log('[Admin] custom notif user.{id}:', e);
                    renderNotif(e);
                })
                .subscribed(() => console.log('[Admin] subscribed user.' + USER_ID))
                .error(e => console.error('[Admin] user.{id} error', e));

            // 3) المحادثة الحالية (مهم! هذا سبب إن الرسائل ما تظهر لايف)
            const convId =
                window.CONVERSATION_ID ||
                document.querySelector('[data-conv-id]')?.getAttribute('data-conv-id') ||
                (location.pathname.match(/\/chat\/(\d+)/) || [])[1];

            if (convId) {
                Echo.private(`conversation.${convId}`)
                    .listen('.message.sent', (e) => {
                        console.log('[Admin] message.sent:', e);

                        // ضيف الرسالة لصندوق الدردشة
                        // غيّر الـselector حسب صفحة الشات عندك
                        const box =
                            document.getElementById('messages') ||
                            document.querySelector('[data-messages]');

                        if (box) {
                            const div = document.createElement('div');
                            div.className = 'mb-3';
                            div.innerHTML = `
              <div class="font-weight-bold">${(e.user && e.user.name) ? e.user.name : 'مستخدم'}</div>
              <div>${e.body ?? ''}</div>
              <small class="text-muted">الآن</small>`;
                            box.appendChild(div);
                            box.scrollTop = box.scrollHeight;
                        }

                        // لو أنت عامل رندر في مكان آخر، ابعث حدثًا مخصصًا للصفحة
                        document.dispatchEvent(new CustomEvent('chat:message', {
                            detail: e
                        }));
                    })
                    .subscribed(() => console.log('[Admin] subscribed conversation.' + convId))
                    .error(err => console.error('[Admin] conversation channel error:', err));
            } else {
                console.warn('[Admin] لا يوجد convId في الصفحة، لن يتم الاشتراك في conversation.*');
            }
        })();
    </script>


</body>

</html>

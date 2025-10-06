<style>

        /*chat*/



        .chat-indicator {
            position: absolute;
            top: 10px;
            right: 4px;
            /* بدّل left/right حسب مكان الأيقونة و RTL */
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: #16a34a;
            box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
            animation: chatPulse 1.8s ease-out infinite, chatGlow 2.2s ease-in-out infinite;
        }

        @keyframes chatPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, .55)
            }

            70% {
                box-shadow: 0 0 0 10px rgba(22, 163, 74, 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0)
            }
        }

        @keyframes chatGlow {

            0%,
            100% {
                filter: drop-shadow(0 0 0 rgba(22, 163, 74, 0))
            }

            50% {
                filter: drop-shadow(0 0 6px rgba(22, 163, 74, .8))
            }
        }






</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container-fluid">

        <!-- Sidebar Toggle Button for Mobile -->
        <button class="btn btn-link me-3 d-lg-none">
            <i  id="sidebarToggle" class="fas fa-bars fa-lg text-success"></i>

        </button>

        <!-- Brand Logo -->
        <a class="navbar-brand fw-bold" style="color: #16A34A;" href="{{ route('teacher.dashboard') }}">
            <i class="fas fa-chalkboard-teacher me-2"></i>
            <span class="d-none d-md-inline">لوحة تحكم المعلم</span>

        </a>



        <div class="center-info" style="color: #fff; background-color:#16A34A; padding:5px; border-radius:5px;">
            {{ Auth::user()->group->center->name ?? 'غير مرتبط بمركز' }}
        </div>

        <!-- Right Side Navbar -->
        <div class="d-flex align-items-center">


            <!-- Notifications Dropdown -->
            <div class="dropdown me-3">

            <!-- ضع هذا القسم داخل الـ navbar أو في المكان المناسب -->
<div class="icon-actions d-flex align-items-center gap-2 flex-nowrap">
    <!-- Chat -->
    <a class="nav-link position-relative p-2" href="{{ route('teacher.chat.index') }}">
       <img src="{{ asset('assets/icon/chat.png') }}" alt="site icon" width="26">
        @if (($chat_unread ?? 0) > 0)
            {{-- <span class="notification-badge">{{ $chat_unread }}</span> --}}
                 <span id="chatIndicator" class="chat-indicator" aria-label="رسائل جديدة"
                                        title="رسائل جديدة"></span>
        @endif
    </a>
    <!-- Notifications -->
    <div class="dropdown">
        <a class="nav-link position-relative p-2" href="#" role="button" id="notificationsDropdown"
           data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('assets/icon/bell-2.png') }}" alt="site icon" width="26">
            <span class="notification-badge">3</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
            <li><h6 class="dropdown-header">الإشعارات</h6></li>
            <li><a class="dropdown-item" href="#">إشعار 1</a></li>
            <li><a class="dropdown-item" href="#">إشعار 2</a></li>
        </ul>
    </div>


</div>


                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="notificationsDropdown">







                    <li>
                        <h6 class="dropdown-header text-center border-bottom pb-2">
                            الإشعارات
                        </h6>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="#">
                            <div class="bg-success bg-opacity-10 p-2 rounded me-2">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div>
                                <div class="small">تم تسجيل حضور الطالب أحمد</div>
                                <span class="text-muted small">منذ ساعة</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item text-center text-success" href="#">
                            عرض جميع الإشعارات
                        </a>
                    </li>



                </ul>




            </div>



            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @php
                        if ($teacher->image) {
                            $src = asset('images/' . $teacher->image->path);
                        } else {
                            $src = 'https://ui-avatars.com/api/?background=random&name=' . $teacher->name;
                        }
                    @endphp

                    <img src="{{ $src }}" class="profile-img me-2" alt="صورة الملف الشخصي">
                    {{-- <span class="d-none d-md-inline fw-bold">{{ $userName }}</span> --}}
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="profileDropdown">
                    <li>
                        <h6 class="dropdown-header text-center border-bottom pb-2">
                            الحساب
                        </h6>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('teacher.profile', Auth::user()->id) }}">
                            <i class="fas fa-user-edit me-2 text-success"></i>
                            الملف الشخصي
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-cog me-2 text-success"></i>
                            الإعدادات
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2 text-danger"></i>
                                تسجيل الخروج
                            </button>
                        </form>
                    </li>
                </ul>

            </div>
        </div>
    </div>
</nav>

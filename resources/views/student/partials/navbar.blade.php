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
    <div class="container-fluid">
        {{-- زر السايدبار للموبايل --}}
        <button id="sidebarToggle" class="btn btn-outline-success d-lg-none me-2" type="button">
            <i class="fas fa-bars"></i>
        </button>

        {{-- عنوان الصفحة --}}
        <span class="navbar-brand mb-0 h1 d-none d-lg-block">@yield('title', 'لوحة الطالب')</span>

        <ul class="navbar-nav ms-auto align-items-center">





            {{-- الإشعارات --}}
            <li class="nav-item dropdown me-2">
                <a class="nav-link position-relative" href="#" id="notifDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    @if ($unreadNotifications > 0)
                        <span class="notification-badge">{{ $unreadNotifications }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notifDropdown"
                    style="min-width: 320px;">
                    <li class="p-3 border-bottom fw-semibold">الإشعارات</li>
                    {{-- مثال عناصر --}}
                    <li><a class="dropdown-item py-3" href="#"><i
                                class="fa-regular fa-circle-check me-2 text-success"></i> تم اعتماد جلسة التسمّع</a>
                    </li>
                    <li><a class="dropdown-item py-3" href="#"><i
                                class="fa-regular fa-calendar me-2 text-primary"></i> موعد مراجعة غدًا 10:00</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-center py-2" href="#">عرض كل الإشعارات</a></li>
                </ul>
            </li>

            {{-- الرسائل --}}
            <li class="nav-item dropdown me-2">
                <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    @if (($chat_unread ?? 0) > 0)
                        <span class="notification-badge"> {{ $chat_unread }}</span>
                    @endif
                    <i class="fa-solid fa-envelope"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="messagesDropdown"
                    style="min-width: 360px;">
                    <li class="p-3 border-bottom d-flex align-items-center justify-content-between">
                        <span class="fw-semibold">الرسائل</span>
                        <a href="#" class="btn btn-sm btn-success">
                            <i class="fa-solid fa-pencil"></i>
                        </a>
                    </li>
                    <li class="p-0">
                        <div style="max-height: 320px; overflow:auto;">
                            @include('student.partials.messages-list')
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider mb-0">
                    </li>
                    <li><a class="dropdown-item text-center py-2" href="#">فتح صندوق الوارد</a></li>
                    <li>
                        <button class="dropdown-item text-center py-2" data-bs-toggle="offcanvas"
                            data-bs-target="#messagesOffcanvas">
                            فتح اللوحة الجانبية
                        </button>
                    </li>
                </ul>
            </li>


            {{--
            <li class="nav-item">
                <a class="nav-link position-relative" href="{{ route('student.chat.index') }}">
                    <i class="fas fa-comments"></i>
                    @if (($chat_unread ?? 0) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $chat_unread }}
                        </span>
                    @endif
                </a>
            </li> --}}



            {{-- بروفايل --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="profileDropdown"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img class="img-profile rounded-circle shadow-sm" src="{{ $avatarSrc }}" alt="صورة الحساب"
                        title="الإعدادات" width="40" height="40">
                    <span class="d-none d-md-inline">{{ $studentUser->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i
                                class="fas fa-user-circle me-2"></i> الملف الشخصي</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-gear me-2"></i> الإعدادات</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i> تسجيل
                                الخروج</button>
                        </form>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</nav>


<script>
    if (window.CURRENT_USER_ID && window.Echo) {
        window.Echo.private(`App.Models.User.${window.CURRENT_USER_ID}`)
            .listen('TestPing', (e) => {
                console.log('✅ وصل البث من TestPing:', e);
            });
    }
</script>

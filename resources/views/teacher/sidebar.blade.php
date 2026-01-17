{{-- Teacher Sidebar --}}

<div class="sidebar bg-dark text-white" id="teacherSidebar" style="width: 280px; min-height: 100vh;">
    <div class="d-flex flex-column h-100">

        {{-- Header --}}
        <div class="text-center py-4 border-bottom border-white border-opacity-10">
            <a href="{{ route('front.index2') }}" class="text-decoration-none text-reset">
                <h5 class="fw-bold mb-0">
                    <img src="{{ asset('assets/icon/teacherLogo.png') }}" alt="logo icon" width="50" height="50">
                    سبيل الرشاد
                </h5>
            </a>
        </div>

        @php
            // حالات التفعيل للأقسام
            $stdActive =
                request()->routeIs('teacher.students.*') || request()->routeIs('teacher.featured-nominations.*');
            $attActive = request()->routeIs('teacher.attendance.*') || request()->routeIs('teacher.attendances.*');
            $memActive = request()->routeIs('teacher.memorization.*') || request()->routeIs('teacher.revisions.*');

            // عدادات
            $pendingAttendance = $pendingAttendance ?? 0; // مرّرها من الكنترولر عند الحاجة
            $unread = $notificationsUnreadCount ?? 0;
        @endphp

        {{-- Menu --}}
        <nav class="flex-grow-1 py-3">
            <ul class="nav flex-column">


                {{-- Dashboard --}}















                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('teacher.dashboard') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.dashboard') }}">
                        <img src="{{ asset('assets/icon/chart.png') }}" alt="Notifications icon" width="30"
                            height="30" style="margin-left: 8px"><span>الإحصائيات</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('teacher.dashboard') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.channel_requests.create') }}">
                        <img src="{{ asset('assets/icon/system.png') }}" alt="site icon">
                        <span>طلب القناة</span>
                    </a>
                </li>

                {{-- Students --}}
                <li class="nav-item mt-2">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.students.*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.students.index') }}">
                        <img src="{{ asset('assets/icon/student.png') }}" alt="student icon"><span>الطلاب</span>
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.featured-nominations.index*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.featured-nominations.index') }}">
                        <img src="{{ asset('assets/icon/outstanding.png') }}" alt="student icon"><span>الطلاب المتميزون
                        </span>
                    </a>
                </li>

                {{-- Attendance (collapsible) --}}
                <li class="nav-item mt-3">
                    <button
                        class="nav-link btn w-100 text-start d-flex align-items-center justify-content-between
              {{ $attActive ? 'active' : 'text-white-50' }}"
                        data-bs-toggle="collapse" data-bs-target="#attCollapse"
                        aria-expanded="{{ $attActive ? 'true' : 'false' }}">
                        <span><img src="{{ asset('assets/icon/attendant-list.png') }}"
                                alt="attendant icon">الحضور</span>

                        <span class="d-inline-flex align-items-center gap-2">
                            @if ($pendingAttendance > 0)
                                <span class="badge bg-danger rounded-pill">{{ $pendingAttendance }}</span>
                            @endif
                            <i class="fas fa-chevron-down sidebar-caret" aria-hidden="true"></i>
                        </span>
                    </button>

                    <div class="collapse {{ $attActive ? 'show' : '' }}" id="attCollapse" data-section="att">
                        <ul class="nav flex-column ms-3 mt-2">
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.attendance.index') || request()->routeIs('teacher.attendances.index') ? 'active' : 'text-white' }}"
                                    href="{{ route('teacher.attendances.index') }}">
                                    حضور اليوم
                                </a>
                            </li>
                            {{-- <li>
                <a class="nav-link small {{ request()->routeIs('#') ? 'active' : 'text-white' }}"
                   href="#">
                  <i class="far fa-file-alt me-2"></i> تقارير الحضور
                </a>
              </li> --}}
                        </ul>
                    </div>
                </li>

                {{-- Memorization & Revision (collapsible) --}}
                <li class="nav-item mt-3">
                    <button
                        class="nav-link btn w-100 text-start d-flex align-items-center justify-content-between
              {{ $memActive ? 'active' : 'text-white-50' }}"
                        data-bs-toggle="collapse" data-bs-target="#memCollapse"
                        aria-expanded="{{ $memActive ? 'true' : 'false' }}">
                        <span><img src="{{ asset('assets/icon/open-book2.png') }}" alt="Notifications icon"
                                width="30" height="30" style="margin-left: 8px"> الحفظ والمراجعة</span>
                        <i class="fas fa-chevron-down sidebar-caret" aria-hidden="true"></i>
                    </button>

                    <div class="collapse {{ $memActive ? 'show' : '' }}" id="memCollapse" data-section="mem">
                        <ul class="nav flex-column ms-3 mt-2">
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.memorization.index') ? 'active' : 'text-white' }}"
                                    href="{{ route('teacher.memorization.index') }}">
                                    سجل التسميع
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.memorization.create') ? 'active' : 'text-white' }}"
                                    href="{{ route('teacher.memorization.create') }}">
                                    إضافة تسميع
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.revisions.index') ? 'active' : 'text-white' }}"
                                    href="{{ route('teacher.revisions.index') }}">
                                    ديوان الحفاظ والمراجعة
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Drills --}}
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.drills.*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.drills.index') }}">
                        <img src="{{ asset('assets/icon/list.png') }}" alt="Notifications icon" width="30"
                            height="30" style="margin-left: 8px"><span>التمارين القصيرة</span>
                    </a>
                </li>


                {{-- reports --}}
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.drills.*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.reports.index') }}">
                        <img src="{{ asset('assets/icon/file.png') }}" alt="Notifications icon" width="30"
                            height="30" style="margin-left: 8px"><span> التقارير</span>
                    </a>
                </li>


                {{-- Evaluations --}}
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.evaluations.*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.evaluations.index') }}">
                        <img src="{{ asset('assets/icon/star.png') }}" alt="stare icon" width="30" height="30"
                            style="margin-left: 8px"><span>التقييمات</span>
                    </a>
                </li>


                <li class="nav-item mt-2">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.sessions.*') ? 'active' : 'text-white' }}"
                        href="{{ route('teacher.remote-sessions.index') }}">
                        <img src="{{ asset('assets/icon/camcorder.png') }}" alt="Notifications icon" width="30"
                            height="30" style="margin-left: 8px"><span>جلسات عن بُعد</span>
                    </a>
                </li>


                {{-- Reports --}}
                {{-- <li class="nav-item mt-2">
          <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.reports.*') ? 'active' : 'text-white' }}"
             href="#">
            <img src="{{ asset('assets/icon/file.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px"><span>التقارير</span>
          </a>
        </li> --}}

            </ul>
        </nav>

        {{-- Footer --}}
        <div class="mt-auto p-3 border-top border-white border-opacity-10">
            <div class="d-flex justify-content-between align-items-center">
                <a href="#" class="text-white-50 small"><img src="{{ asset('assets/icon/settings.png') }}"
                        alt="settings icon" width="26"> الإعدادات</a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt me-1"></i>
                        خروج</button>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- تحسينات نمطية بسيطة --}}
<style>
    .nav-item span {
        color: rgb(255, 255, 255);
    }

    .sidebar .nav-link.active {
        color: #fff !important;
        border-radius: .5rem;
    }

    .sidebar .nav-link:hover {
        color: #fff !important;
    }

    .sidebar .nav-link .badge {
        font-size: .7rem;
    }

    .nav-link {
        color: #4a4a4a
    }

    .quick-add-btn:hover {
        background-color: var(--teacher-green-dark, #047857);
    }
</style>

{{-- تذكّر حالة الطيّ لكل مجموعة + خيار إخفاء/إظهار السايدبار إن أردت --}}
<script>
    (function() {
        const key = 'teacher_sidebar_sections';
        const saved = JSON.parse(localStorage.getItem(key) || '{}');

        // استرجاع الحالة
        document.querySelectorAll('#teacherSidebar .collapse[data-section]').forEach(el => {
            const id = el.getAttribute('data-section');
            if (saved[id] === true) el.classList.add('show');
            if (saved[id] === false) el.classList.remove('show');

            el.addEventListener('shown.bs.collapse', () => {
                saved[id] = true;
                localStorage.setItem(key, JSON.stringify(saved));
            });
            el.addEventListener('hidden.bs.collapse', () => {
                saved[id] = false;
                localStorage.setItem(key, JSON.stringify(saved));
            });
        });
    })();
</script>

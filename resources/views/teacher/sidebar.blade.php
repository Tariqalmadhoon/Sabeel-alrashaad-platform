{{-- Teacher Sidebar --}}

<div class="sidebar bg-dark text-white" id="teacherSidebar" style="width: 280px; min-height: 100vh;">
    <div class="d-flex flex-column h-100">

        {{-- Header --}}
        <div class="text-center py-4 border-bottom border-white border-opacity-10">
            <h5 class="fw-bold mb-0"><i class="fas fa-chalkboard-teacher me-2"></i> لوحة المعلّم</h5>
            <small class="text-white-50">الإصدار {{ config('app.version', '1.0') }}</small>
        </div>


        {{-- Menu --}}
        <nav class="flex-grow-1 py-3">
            <ul class="nav flex-column">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('teacher.dashboard') ? 'active' : 'text-white-50' }}"
                        href="{{ route('teacher.dashboard') }}">
                        <i class="fas fa-chart-line me-2"></i><span>الإحصائيات</span>
                    </a>
                </li>

                {{-- Students --}}
                 @php
                    $attActive =
                        request()->routeIs('teacher.students.*') || request()->routeIs('teacher.attendances.*');
                @endphp
                {{-- <li class="nav-item mt-2"> --}}
                         <li class="nav-item mt-3">
                    <button
                        class="nav-link btn w-100 text-start d-flex align-items-center justify-content-between
              {{ $attActive ? 'active' : 'text-white-50' }}"
                        data-bs-toggle="collapse" data-bs-target="#collapseStudents"
                        aria-expanded="{{ $attActive ? 'true' : 'false' }}">
                        <span><i class="fas fa-user-graduate me-2"></i> الطلاب</span>
                        <i class="fas fa-chevron-down sidebar-caret" aria-hidden="true"></i>
                    </button>
              <div class="collapse {{ $attActive ? 'show' : '' }}" id="collapseStudents" data-section="att">
                        <ul class="nav flex-column ms-3 mt-2">
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.students.index') || request()->routeIs('teacher.students.index') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.students.index') }}">
                                     قائمة الطلاب
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.featured-nominations.index') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.featured-nominations.index') }}">
                                      الطلاب المتميزون
                                </a>
                            </li>
                        </ul>
                    </div>
                
            </li>




                {{-- Attendance (collapsible) --}}
                @php
                    $attActive =
                        request()->routeIs('teacher.attendance.*') || request()->routeIs('teacher.attendances.*');
                    $pendingAttendance = $pendingAttendance ?? 0; // مرّرها من الكنترولر
                @endphp
                <li class="nav-item mt-3">
                    <button
                        class="nav-link btn w-100 text-start d-flex align-items-center justify-content-between
              {{ $attActive ? 'active' : 'text-white-50' }}"
                        data-bs-toggle="collapse" data-bs-target="#attCollapse"
                        aria-expanded="{{ $attActive ? 'true' : 'false' }}">
                        <span><i class="fas fa-calendar-check me-2"></i> الحضور</span>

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
                                <a class="nav-link small {{ request()->routeIs('teacher.attendance.index') || request()->routeIs('teacher.attendances.index') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.attendances.index') }}">
                                    <i class="far fa-circle me-2"></i> حضور اليوم
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('#') ? 'active' : 'text-white-50' }}"
                                    href="#">
                                    <i class="far fa-file-alt me-2"></i> تقارير الحضور
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Memorization & Revision (collapsible) --}}
                @php
                    $memActive =
                        request()->routeIs('teacher.memorization.*') || request()->routeIs('teacher.revisions.*');
                @endphp
                <li class="nav-item mt-3">
                    <button
                        class="nav-link btn w-100 text-start d-flex align-items-center justify-content-between
              {{ $memActive ? 'active' : 'text-white-50' }}"
                        data-bs-toggle="collapse" data-bs-target="#memCollapse"
                        aria-expanded="{{ $memActive ? 'true' : 'false' }}">
                        <span><i class="fas fa-book-open me-2"></i> الحفظ والمراجعة</span>
                        <i class="fas fa-chevron-down sidebar-caret" aria-hidden="true"></i>
                    </button>

                    <div class="collapse {{ $memActive ? 'show' : '' }}" id="memCollapse" data-section="mem">
                        <ul class="nav flex-column ms-3 mt-2">
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.memorization.index') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.memorization.index') }}">
                                    <i class="far fa-circle me-2"></i> سجل التسميع
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.memorization.create') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.memorization.create') }}">
                                    <i class="far fa-plus-square me-2"></i> إضافة تسميع
                                </a>
                            </li>
                            <li>
                                <a class="nav-link small {{ request()->routeIs('teacher.revisions.index') ? 'active' : 'text-white-50' }}"
                                    href="{{ route('teacher.revisions.index') }}">
                                    <i class="fas fa-repeat me-2"></i> المراجعات
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Evaluations --}}
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.evaluations.*') ? 'active' : 'text-white-50' }}"
                        href="{{ route('teacher.evaluations.index') }}">
                        <i class="fas fa-star me-2"></i><span>التقييمات</span>
                    </a>
                </li>

                {{-- Assignments / Sessions (optional) --}}
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.assignments.*') ? 'active' : 'text-white-50' }}"
                        href="#">
                        <i class="fas fa-tasks me-2"></i><span>المهام والواجبات</span>
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.sessions.*') ? 'active' : 'text-white-50' }}"
                        href="{{ route('teacher.remote-sessions.index') }}">
                        <i class="fas fa-video me-2"></i><span>جلسات عن بُعد</span>
                    </a>
                </li>

                {{-- Notifications --}}
                @php $unread = $notificationsUnreadCount ?? 0; @endphp
                <li class="nav-item mt-3">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('teacher.notifications.*') ? 'active' : 'text-white-50' }}"
                        href="#">
                        <span><i class="fas fa-bell me-2"></i> الإشعارات</span>
                        @if ($unread > 0)
                            <span class="badge bg-danger rounded-pill">{{ $unread }}</span>
                        @endif
                    </a>
                </li>

                {{-- Reports --}}
                <li class="nav-item mt-2">
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('teacher.reports.*') ? 'active' : 'text-white-50' }}"
                        href="#">
                        <i class="fas fa-file-export me-2"></i><span>التقارير</span>
                    </a>
                </li>

            </ul>
        </nav>

        {{-- Footer --}}
        <div class="mt-auto p-3 border-top border-white border-opacity-10">
            <div class="d-flex justify-content-between align-items-center">
                <a href="#" class="text-white-50 small"><i class="fas fa-cog me-1"></i> الإعدادات</a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt me-1"></i> خروج</button>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- تحسينات نمطية بسيطة --}}
<style>
    .sidebar .nav-link.active {
        background: rgba(255, 255, 255, .08);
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
        color: #4A4A4A
    }

    .quick-add-btn:hover {
        background-color: #127A3A;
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

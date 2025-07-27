<div class="sidebar">
    <div class="d-flex flex-column h-100">
        <!-- Sidebar Header -->
        <div class="text-center py-4 border-bottom border-white border-opacity-10">
            <h4 class="fw-bold mb-0">
                <i class="fas fa-chalkboard-teacher me-2"></i>
                لوحة المعلم
            </h4>
            <small class="text-white-50">الإصدار 1.0</small>
        </div>

        <!-- Sidebar Menu -->
        <nav class="flex-grow-1 py-4">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"
                       href="{{ route('teacher.dashboard') }}">
                        <i class="fas fa-chart-line me-2"></i>
                        الإحصائيات
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}"
                       href="{{ route('teacher.students.index') }}">
                        <i class="fas fa-user-graduate me-2"></i>
                        الطلاب
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.attendances.*') ? 'active' : '' }}"
                       href="{{ route('teacher.attendances.index') }}">
                        <i class="fas fa-calendar-check me-2"></i>
                        الحضور
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.memorization.index') ? 'active' : '' }}"
                       href="{{ route('teacher.memorization.index') }}">
                        <i class="fas fa-book-open me-2"></i>
                        سجل التسميع
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.memorization.create') ? 'active' : '' }}"
                       href="{{ route('teacher.memorization.create') }}">
                        <i class="fas fa-plus-circle me-2"></i>
                        إضافة تسميع
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.revisions.*') ? 'active' : '' }}"
                       href="{{ route('teacher.revisions.index') }}">
                        <i class="fas fa-repeat me-2"></i>
                        المراجعة
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.evaluations.*') ? 'active' : '' }}"
                       href="{{ route('teacher.evaluations.index') }}">
                        <i class="fas fa-star me-2"></i>
                        التقييمات
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar Footer -->

    </div>
</div>

@php
    // يمكنك تمرير $active من الكنترولر أو الاعتماد على request()->routeIs()
@endphp

<aside class="sidebar">
    <div class="logo-container px-3 py-4 border-bottom border-white border-opacity-25">
        <a href="{{ route('student.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo" width="36" height="36" class="ms-2">
            <span class="fs-5 fw-bold">{{env('APP_NAME')}}</span>
        </a>
    </div>

    <div class="p-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"
                    href="{{ route('student.dashboard') }}">
                    <i class="fa-solid fa-gauge-high me-2"></i> لوحة التحكم
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="text-white-50 small mb-2">الحِفْظ</div>
                <a class="nav-link {{ request()->routeIs('student.memorization.index') ? 'active' : '' }}"
                    href="{{route('student.memorization')}}">
                    <i class="fa-solid fa-book-quran me-2"></i> محفوظاتي
                </a>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <i class="fa-solid fa-rotate me-2"></i> المراجعة
                </a>


                {{-- Drills --}}
<li class="nav-item mt-3">
  <a class="nav-link d-flex align-items-center {{ request()->routeIs('student.drills.*') ? 'active' : 'text-white-50' }}"
     href="{{ route('student.drills.index') }}">
    <i class="fas fa-bolt me-2"></i><span>التمارين القصيرة</span>
  </a>
</li>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <i class="fa-solid fa-chalkboard-user me-2"></i> الجلسات
                </a>

                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <i class="fa-solid fa-graduation-cap me-2"></i> الدورات والانشطة
                </a>
            </li>



            <li class="nav-item mt-3">
                <div class="text-white-50 small mb-2">الحساب</div>
                <a class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}"
                    href="{{ route('student.profile') }}">
                    <i class="fa-solid fa-user me-2"></i> الملف الشخصي
                </a>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <i class="fa-solid fa-gear me-2"></i> الإعدادات
                </a>

            </li>
        </ul>
    </div>
</aside>

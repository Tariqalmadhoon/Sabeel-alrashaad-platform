@php
    // يمكنك تمرير $active من الكنترولر أو الاعتماد على request()->routeIs()
@endphp
<style>
    img {
  margin-left: 8px;
  width: 30px;
  height: 30px;
}

    </style>
<aside class="sidebar">
    <div class="logo-container px-3 py-4 border-bottom border-white border-opacity-25">
        <a href="{{ route('front.index2') }}" class="d-flex align-items-center text-white text-decoration-none">
            <img src="{{ asset('assets/icon/quran.png') }}" alt="Logo" width="50" height="50" class="ms-2">
            <span class="fs-5 fw-bold p-3">سبيل الرشاد</span>
        </a>
    </div>

    <div class="p-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"
                    href="{{ route('student.dashboard') }}">
                    <img src="{{ asset('assets/icon/speedometer.png') }}" alt="dashboarde icon"> لوحة التحكم
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="text-white-50 small mb-2">الحِفْظ</div>
                <a class="nav-link {{ request()->routeIs('student.memorization.index') ? 'active' : '' }}"
                    href="{{route('student.memorization')}}">
                    <i class="fa-solid fa-book-quran me-2"></i> محفوظاتي
                </a>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="{{route('student.revision')}}">
                    <img src="{{ asset('assets/icon/review.png') }}" alt="review icon"> ديوان الحفاظ
                </a>


                {{-- Drills --}}
<li class="nav-item mt-3">
  <a class="nav-link d-flex align-items-center {{ request()->routeIs('student.drills.*') ? 'active' : '' }}"
     href="{{ route('student.drills.index') }}">
    <i class="fas fa-bolt me-2"></i><span>التمارين القصيرة</span>
  </a>
</li>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="{{route('student.remote-sessions.index')}}">
                    <img src="{{ asset('assets/icon/training2.png') }}" alt="glesat icon" > الجلسات
                </a>

                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <img src="{{ asset('assets/icon/online-learning.png') }}" alt="dorat icon" > الدورات والانشطة
                </a>
            </li>



            <li class="nav-item mt-3">
                <div class="text-white-50 small mb-2">الحساب</div>
                <a class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}"
                    href="{{ route('student.profile') }}">
                    <img src="{{ asset('assets/icon/user.png') }}" alt="profile icon" > الملف الشخصي
                </a>
                <a class="nav-link {{ request()->routeIs('#') ? 'active' : '' }}" href="#">
                    <img src="{{ asset('assets/icon/settings.png') }}" alt="settings icon" > الإعدادات
                </a>

            </li>
        </ul>
    </div>
</aside>

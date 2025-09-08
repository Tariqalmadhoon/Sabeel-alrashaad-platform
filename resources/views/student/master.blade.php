<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة الطالب')</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    {{-- Bootstrap RTL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    {{-- Tajawal --}}
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    {{-- Animate.css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/student-dashboard.css') }}">

    @yield('css')
</head>
<body>

    {{-- Sidebar --}}
    @include('student.partials.sidebar')

    <div class="main-content">
        {{-- Navbar --}}
        @include('student.partials.navbar')

        <main class="container-fluid py-4 px-4">
            @yield('content')
        </main>
    </div>

    {{-- Back to top --}}
    <button id="backToTop" class="btn btn-success btn-floating shadow"
            style="position: fixed; bottom: 20px; left: 20px; display: none; z-index: 1050;">
        <i class="fas fa-arrow-up"></i>
    </button>

    {{-- Offcanvas: رسائل --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="messagesOffcanvas" aria-labelledby="messagesOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="messagesOffcanvasLabel">الرسائل</h5>
            <button type="button" class="btn-close text-reset ms-0" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
        </div>
        <div class="offcanvas-body">
            @include('student.partials.messages-list')
        </div>
    </div>

    {{-- jQuery + Bootstrap --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- ملفك --}}
    <script src="{{ asset('assets/js/student-dashboard.js') }}"></script>

    {{-- Pusher + Laravel Echo --}}
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>
<meta name="csrf-token" content="{{ csrf_token() }}"> {{-- في <head> --}}

<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>

    @yield('js')

</body>
</html>

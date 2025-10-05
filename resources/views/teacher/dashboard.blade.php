@extends('teacher.master')

@section('title', 'لوحة التحكم')

@section('content')
<div class="container-fluid ">


      <div class="mb-4" >
                <h1 class="h3 mb-1 ">مرحبًا بك، {{ Auth::user()->name }}!</h1>
                <p class="text-muted mb-0">هذه الاحصائيات العامة لمجموعتك </p>
            </div>

    {{-- Dashboard Cards --}}
    <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
            <div class="dashboard-card bg-gradient shadow p-4" style="color:#4A4A4A; ">
                <h5><img src="{{ asset('assets/icon/consortium.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px">عدد الحلقات</h5>
                <h2>{{ $groupCount }}</h2>
            </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="dashboard-card bg-gradient shadow p-4" style="color:#4A4A4A; ">
                <h5><img src="{{ asset('assets/icon/reading-book.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px">عدد الطلاب</h5>
                <h2>{{ $studentCount }}</h2>
            </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="dashboard-card bg-gradient shadow p-4" style="color:#4A4A4A; ">
                <h5><img src="{{ asset('assets/icon/quran3.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px">عدد التسميعات</h5>
                <h2>{{ $memorizationCount }}</h2>
            </div>
        </div>
        <div class="col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="dashboard-card bg-gradient shadow  p-4" style="color:#4A4A4A; ">
                <h5><img src="{{ asset('assets/icon/Number reviews.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px">عدد المراجعات</h5>
                <h2>{{ $revisionCount }}</h2>
            </div>
        </div>
        <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="dashboard-card bg-gradient shadow p-4" style="color:#4A4A4A; ">
                <h5><img src="{{ asset('assets/icon/schedule.png') }}" alt="Notifications icon" width="30" height="30" style="margin-left: 8px">عدد الحضور</h5>
                <h2>{{ $attendanceCount }}</h2>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
@endsection

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .profile-nav-image {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #28a745;
    }
    .profile-nav-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .dashboard-card {
        border-radius: 1rem;
        transition: transform 0.3s;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
    }
    .bg-gradient {
        background: linear-gradient(135deg, #28a745, #218838);
    }


</style>
@endsection

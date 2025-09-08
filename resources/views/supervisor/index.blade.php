@extends('supervisor.master')
@section('content')
@section('title', 'Admin page')

<div class="container">
    <style>
        .hero-stats {
            background:  #16A34A;;
            border-radius: 1rem
        }

        .stat-tile {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .06)
        }

        .stat-label {
            font-size: .78rem;
            letter-spacing: .06em;
            font-weight: 700;
            color: #6b7280
        }

        /* رمادي */
        .stat-value {
            font-weight: 800;
            font-size: 1.4rem;
            color: #111827
        }

        .trend {
            font-size: .8rem
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff
        }

        .grad-coral {
            background: linear-gradient(135deg, #fb7185, #f97316)
        }

        .grad-orange {
            background: linear-gradient(135deg, #f59e0b, #f97316)
        }

        .grad-pink {
            background: linear-gradient(135deg, #ec4899, #8b5cf6)
        }

        .grad-cyan {
            background: linear-gradient(135deg, #06b6d4, #3b82f6)
        }
    </style>

    <div class="hero-stats text-white p-4 p-lg-5 mb-4">
        <h1 class="mb-2">مرحباً بك، {{ Auth::user()->name }}</h1>
        <p class="mb-0">لوحة تحكم المشرف</p>
    </div>


    <div class="row g-3">

        {{-- المعلمون --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-tile d-flex align-items-center justify-content-between p-3">
                <div class="text-end w-100 me-3">
                    
                    
                    <div class="stat-label"><img src="{{ asset('assets/icon/teacher.png') }}" alt="trainer icon" width="30" height="30">
                        <span style="font-size: 18px">المعلمون</span>

                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stat-value">{{ $teachersCount }}</div>
                    </div>

                </div>
            </div>
        </div>

        {{-- الطلاب --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-tile d-flex align-items-center justify-content-between p-3">
                <div class="text-end w-100 me-3">
                    <div class="stat-label">
                        <img src="{{ asset('assets/icon/reading.png') }}" alt="trainer icon" width="30" height="30">
                        <span style="font-size: 18px">الطلاب</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stat-value">{{ $studentsCount }}</div>
                        
                    </div>

                </div>
            </div>
        </div>




        {{-- معدل حضور الشهر --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-tile d-flex align-items-center justify-content-between p-3">
                <div class="text-end w-100 me-3">
                    <div class="stat-label">
                        <img src="{{ asset('assets/icon/percentage.png') }}" alt="trainer icon" width="30" height="30">
                        <span style="font-size: 18px">نسبة الحضور</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stat-value">{{ $monthlyAttendanceRatePresent }}%</div>
                    </div>

                </div>
            </div>
        </div>
        {{-- معدل غياب الشهر --}}
        <div class="col-xl-3 col-md-6">
            <div class="stat-tile d-flex align-items-center justify-content-between p-3">
                <div class="text-end w-100 me-3">
                    <div class="stat-label">
                        <img src="{{ asset('assets/icon/percentage.png') }}" alt="trainer icon" width="30" height="30">
                        
                        <span style="font-size: 18px">نسبة الغياب</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stat-value">{{ $monthlyAttendanceRateAbsent }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

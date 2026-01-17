@extends('teacher.master')

@section('title', 'لوحة التحكم - الإحصائيات')

@section('css')
{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
{{-- AOS Animation --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* ========================================
   TEACHER DASHBOARD - Modern Statistics UI
   Brand: #059669 (Emerald)
   ======================================== */

.teacher-dashboard-stats {
    --stats-primary: #059669;
    --stats-dark: #047857;
    --stats-light: rgba(5, 150, 105, 0.08);
    --stats-gradient: linear-gradient(135deg, #059669 0%, #10b981 55%, #34d399 100%);
    --stats-gradient-dark: linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%);
    --stats-shadow: 0 4px 20px rgba(5, 150, 105, 0.25);
    --stats-glow: 0 0 30px rgba(5, 150, 105, 0.4);
}

/* Hero Header */
.stats-hero {
    background: var(--stats-gradient);
    border-radius: 20px;
    padding: 2rem 1.5rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--stats-shadow);
}

.stats-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.15) 0%, transparent 40%),
        url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    animation: patternFloat 20s linear infinite;
    pointer-events: none;
}

@keyframes patternFloat {
    0% { background-position: 0 0, 100% 100%, 0 0; }
    100% { background-position: 60px 60px, 100% 100%, 60px 60px; }
}

.stats-hero h1 {
    color: #fff;
    font-size: 1.6rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
    position: relative;
    z-index: 1;
}

.stats-hero p {
    color: rgba(255,255,255,0.9);
    font-size: 0.95rem;
    margin: 0;
    position: relative;
    z-index: 1;
}

.stats-hero-icon {
    position: absolute;
    left: 2rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 3.5rem;
    color: rgba(255,255,255,0.12);
    z-index: 0;
}

/* KPI Cards Grid */
.stats-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.stats-kpi-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 1px solid rgba(5, 150, 105, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.stats-kpi-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--stats-shadow), var(--stats-glow);
    border-color: var(--stats-primary);
}

.stats-kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 80px;
    height: 80px;
    background: var(--stats-gradient);
    opacity: 0.08;
    border-radius: 0 16px 0 80%;
    transition: all 0.4s ease;
}

.stats-kpi-card:hover::before {
    opacity: 0.15;
    width: 100px;
    height: 100px;
}

.stats-kpi-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.stats-kpi-icon {
    width: 45px;
    height: 45px;
    background: var(--stats-light);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.stats-kpi-icon img {
    width: 26px;
    height: 26px;
}

.stats-kpi-card:hover .stats-kpi-icon {
    background: var(--stats-gradient);
    transform: scale(1.1) rotate(-5deg);
}

.stats-kpi-card:hover .stats-kpi-icon img {
    filter: brightness(0) invert(1);
}

.stats-kpi-label {
    font-size: 0.85rem;
    color: #6b7280;
    font-weight: 500;
}

.stats-kpi-value {
    font-size: 2rem;
    font-weight: 800;
    color: #1f2937;
    line-height: 1.2;
    position: relative;
    z-index: 1;
}

/* Charts Section */
.stats-section-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stats-section-title i {
    color: var(--stats-primary);
}

.stats-charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

@media (max-width: 768px) {
    .stats-charts-grid {
        grid-template-columns: 1fr;
    }
    .stats-kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .stats-kpi-grid {
        grid-template-columns: 1fr;
    }
}

.stats-chart-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.25rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 1px solid rgba(5, 150, 105, 0.1);
    transition: all 0.4s ease;
}

.stats-chart-card:hover {
    box-shadow: var(--stats-shadow);
    border-color: rgba(5, 150, 105, 0.2);
}

.stats-chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--stats-light);
}

.stats-chart-title {
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stats-chart-title i {
    color: var(--stats-primary);
}

.stats-chart-badge {
    background: var(--stats-light);
    color: var(--stats-primary);
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.stats-chart-container {
    position: relative;
    height: 250px;
}

.stats-chart-doughnut {
    height: 280px;
}

/* Animation */
[data-aos] {
    transition-property: transform, opacity;
}
</style>
@endsection

@section('content')
<div class="teacher-dashboard-stats">
    
    {{-- Hero Header --}}
    <div class="stats-hero" data-aos="fade-down" data-aos-duration="800">
        <i class="fas fa-chart-line stats-hero-icon"></i>
        <h1><i class="fas fa-tachometer-alt me-2"></i> مرحبًا بك، {{ Auth::user()->name }}!</h1>
        <p>لوحة الإحصائيات الشاملة لمجموعتك وطلابك</p>
    </div>

    {{-- KPI Cards --}}
    <div class="stats-kpi-grid">
        {{-- Groups --}}
        <div class="stats-kpi-card" data-aos="zoom-in" data-aos-delay="100">
            <div class="stats-kpi-header">
                <div class="stats-kpi-icon">
                    <img src="{{ asset('assets/icon/consortium.png') }}" alt="الحلقات">
                </div>
                <div class="stats-kpi-label">عدد الحلقات</div>
            </div>
            <div class="stats-kpi-value" data-countup data-target="{{ $groupCount }}">0</div>
        </div>

        {{-- Students --}}
        <div class="stats-kpi-card" data-aos="zoom-in" data-aos-delay="200">
            <div class="stats-kpi-header">
                <div class="stats-kpi-icon">
                    <img src="{{ asset('assets/icon/reading-book.png') }}" alt="الطلاب">
                </div>
                <div class="stats-kpi-label">عدد الطلاب</div>
            </div>
            <div class="stats-kpi-value" data-countup data-target="{{ $studentCount }}">0</div>
        </div>

        {{-- Memorizations --}}
        <div class="stats-kpi-card" data-aos="zoom-in" data-aos-delay="300">
            <div class="stats-kpi-header">
                <div class="stats-kpi-icon">
                    <img src="{{ asset('assets/icon/quran3.png') }}" alt="التسميعات">
                </div>
                <div class="stats-kpi-label">عدد التسميعات</div>
            </div>
            <div class="stats-kpi-value" data-countup data-target="{{ $memorizationCount }}">0</div>
        </div>

        {{-- Revisions --}}
        <div class="stats-kpi-card" data-aos="zoom-in" data-aos-delay="400">
            <div class="stats-kpi-header">
                <div class="stats-kpi-icon">
                    <img src="{{ asset('assets/icon/Number reviews.png') }}" alt="المراجعات">
                </div>
                <div class="stats-kpi-label">عدد المراجعات</div>
            </div>
            <div class="stats-kpi-value" data-countup data-target="{{ $revisionCount }}">0</div>
        </div>

        {{-- Attendance --}}
        <div class="stats-kpi-card" data-aos="zoom-in" data-aos-delay="500">
            <div class="stats-kpi-header">
                <div class="stats-kpi-icon">
                    <img src="{{ asset('assets/icon/schedule.png') }}" alt="الحضور">
                </div>
                <div class="stats-kpi-label">عدد الحضور</div>
            </div>
            <div class="stats-kpi-value" data-countup data-target="{{ $attendanceCount }}">0</div>
        </div>
    </div>

    {{-- Charts Section Title --}}
    <h4 class="stats-section-title" data-aos="fade-up">
        <i class="fas fa-chart-bar"></i>
        التحليلات البيانية
    </h4>

    {{-- Charts Grid --}}
    <div class="stats-charts-grid">
        {{-- Weekly Attendance Line Chart --}}
        <div class="stats-chart-card" data-aos="fade-up" data-aos-delay="100">
            <div class="stats-chart-header">
                <div class="stats-chart-title">
                    <i class="fas fa-chart-line"></i>
                    اتجاه الحضور الأسبوعي
                </div>
                <span class="stats-chart-badge">آخر 7 أيام</span>
            </div>
            <div class="stats-chart-container">
                <canvas id="attendanceLineChart"></canvas>
            </div>
        </div>

        {{-- Performance Bar Chart --}}
        <div class="stats-chart-card" data-aos="fade-up" data-aos-delay="200">
            <div class="stats-chart-header">
                <div class="stats-chart-title">
                    <i class="fas fa-chart-bar"></i>
                    الأداء حسب النوع
                </div>
                <span class="stats-chart-badge">هذا الشهر</span>
            </div>
            <div class="stats-chart-container">
                <canvas id="performanceBarChart"></canvas>
            </div>
        </div>

        {{-- Students Distribution Doughnut --}}
        <div class="stats-chart-card" data-aos="fade-up" data-aos-delay="300">
            <div class="stats-chart-header">
                <div class="stats-chart-title">
                    <i class="fas fa-chart-pie"></i>
                    توزيع مستوى الطلاب
                </div>
                <span class="stats-chart-badge">نظرة عامة</span>
            </div>
            <div class="stats-chart-container stats-chart-doughnut">
                <canvas id="levelDoughnutChart"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
{{-- AOS Animation --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
(function() {
    'use strict';

    // ========================================
    // Initialize AOS
    // ========================================
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-cubic'
    });

    // ========================================
    // COUNT-UP ANIMATION
    // ========================================
    function animateCountUp(element) {
        const target = parseInt(element.dataset.target) || 0;
        const duration = 2000;
        const frameDuration = 1000 / 60;
        const totalFrames = Math.round(duration / frameDuration);
        let frame = 0;

        const counter = setInterval(() => {
            frame++;
            const progress = frame / totalFrames;
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(target * easeOut);
            
            element.textContent = current;
            
            if (frame === totalFrames) {
                clearInterval(counter);
                element.textContent = target;
            }
        }, frameDuration);
    }

    // Trigger count-up when elements are visible
    const countupObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCountUp(entry.target);
                countupObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-countup]').forEach(el => {
        countupObserver.observe(el);
    });

    // ========================================
    // CHART.JS CONFIGURATION
    // ========================================
    const primaryColor = '#059669';
    const gradientColors = ['#059669', '#10b981', '#34d399', '#6ee7b7'];

    Chart.defaults.font.family = "'Tajawal', sans-serif";
    Chart.defaults.responsive = true;
    Chart.defaults.maintainAspectRatio = false;

    // ========================================
    // PLACEHOLDER DATA (uses backend if available)
    // ========================================
    const weekDays = ['السبت', 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'];
    const weeklyAttendance = [85, 90, 78, 92, 88, 95, 87];
    
    const performanceTypes = ['التسميع', 'المراجعة', 'الحضور', 'التجويد'];
    const performanceData = [{{ $memorizationCount ?? 45 }}, {{ $revisionCount ?? 32 }}, {{ $attendanceCount ?? 120 }}, 28];

    const levelLabels = ['مبتدئ', 'متوسط', 'متقدم', 'متميز'];
    const levelCounts = [8, 15, 12, 7];

    // ========================================
    // CHART INITIALIZATION
    // ========================================
    
    // Line Chart - Weekly Attendance
    const attendanceCtx = document.getElementById('attendanceLineChart');
    if (attendanceCtx) {
        const gradient = attendanceCtx.getContext('2d').createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(5, 150, 105, 0.4)');
        gradient.addColorStop(1, 'rgba(5, 150, 105, 0)');

        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: weekDays,
                datasets: [{
                    label: 'نسبة الحضور %',
                    data: weeklyAttendance,
                    borderColor: primaryColor,
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: primaryColor,
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: primaryColor
                }]
            },
            options: {
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: primaryColor,
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => `${ctx.parsed.y}%`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 60,
                        max: 100,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { callback: (val) => val + '%' }
                    },
                    x: { grid: { display: false } }
                },
                animation: { duration: 1500, easing: 'easeOutQuart' }
            }
        });
    }

    // Bar Chart - Performance by Type
    const performanceCtx = document.getElementById('performanceBarChart');
    if (performanceCtx) {
        new Chart(performanceCtx, {
            type: 'bar',
            data: {
                labels: performanceTypes,
                datasets: [{
                    label: 'العدد',
                    data: performanceData,
                    backgroundColor: gradientColors,
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 35
                }]
            },
            options: {
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: primaryColor,
                        callbacks: {
                            label: (ctx) => `${ctx.parsed.y} سجل`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: { grid: { display: false } }
                },
                animation: { duration: 1200, easing: 'easeOutBounce' }
            }
        });
    }

    // Doughnut Chart - Level Distribution
    const levelCtx = document.getElementById('levelDoughnutChart');
    if (levelCtx) {
        new Chart(levelCtx, {
            type: 'doughnut',
            data: {
                labels: levelLabels,
                datasets: [{
                    data: levelCounts,
                    backgroundColor: gradientColors,
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: primaryColor,
                        callbacks: {
                            label: (ctx) => {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = Math.round((ctx.parsed / total) * 100);
                                return `${ctx.label}: ${ctx.parsed} طالب (${pct}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1500
                }
            }
        });
    }

})();
</script>
@endpush

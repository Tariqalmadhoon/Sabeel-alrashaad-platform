@extends('supervisor.master')
@section('title', 'Supervisor Dashboard')

@section('content')
<div class="container-fluid py-4 dashboard-shell" dir="rtl">
    <style>
        .dashboard-shell {
            background: #f8fafc;
            color: #0f172a;
        }

        .dashboard-shell {
            font-family: 'Inter', 'Cairo', system-ui, -apple-system, sans-serif;
            letter-spacing: 0.01em;
        }

        /* Ensure icon fonts keep their own face */
        .dashboard-shell .fa,
        .dashboard-shell .fas,
        .dashboard-shell .far,
        .dashboard-shell .fal,
        .dashboard-shell .fab,
        .dashboard-shell .fa-solid,
        .dashboard-shell .fa-regular,
        .dashboard-shell .fa-light,
        .dashboard-shell .fa-thin,
        .dashboard-shell .fa-duotone {
            font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "Font Awesome 6 Brands", "Font Awesome 5 Brands", sans-serif !important;
            font-weight: 900;
            letter-spacing: normal;
        }

        .eyebrow {
            text-transform: uppercase;
            font-size: .78rem;
            letter-spacing: .14em;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: .1rem;
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            color: #ecfeff;
            box-shadow: 0 20px 60px rgba(14, 165, 233, 0.25);
            background: linear-gradient(135deg, #0ea5e9, #0ea5e9 15%, #059669 80%);
        }

        .hero-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.14), transparent 45%),
                        radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.12), transparent 40%),
                        linear-gradient(120deg, rgba(255, 255, 255, 0.08), transparent 50%);
            pointer-events: none;
        }

        .hero-title {
            font-weight: 800;
            font-size: 1.9rem;
        }

        .text-soft {
            color: rgba(255, 255, 255, 0.85);
        }

        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.15);
        }

        .filter-toolbar {
            background: #fff;
            border-radius: 14px;
            padding: .4rem;
            box-shadow: 0 10px 40px rgba(15, 23, 42, 0.08);
        }

        .filter-btn {
            border: none;
            background: transparent;
            padding: .65rem 1.05rem;
            border-radius: 12px;
            font-weight: 700;
            color: #475569;
            transition: all 0.18s ease;
            min-width: 96px;
        }

        .filter-btn:hover,
        .filter-btn:focus {
            color: #0f172a;
            background: rgba(16, 185, 129, 0.12);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.25);
        }

        .kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            padding: 1.15rem 1.2rem;
            background: #fff;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.07);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-height: 188px;
        }

        .gradient-mint { background: linear-gradient(140deg, rgba(16, 185, 129, 0.14), rgba(16, 185, 129, 0.04)); }
        .gradient-blue { background: linear-gradient(140deg, rgba(14, 165, 233, 0.15), rgba(14, 165, 233, 0.05)); }
        .gradient-amber { background: linear-gradient(140deg, rgba(245, 158, 11, 0.16), rgba(245, 158, 11, 0.06)); }
        .gradient-rose { background: linear-gradient(140deg, rgba(239, 68, 68, 0.16), rgba(239, 68, 68, 0.06)); }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
        }

        .kpi-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.35), transparent 40%);
            pointer-events: none;
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .6rem;
            margin-bottom: .4rem;
        }

        .icon-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            color: #047857;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .kpi-label {
            font-size: .9rem;
            letter-spacing: .04em;
            color: #475569;
            margin-bottom: .15rem;
        }

        .kpi-number {
            font-weight: 900;
            font-size: 1.8rem;
            color: #0f172a;
            line-height: 1.1;
        }

        .delta-badge {
            font-size: .82rem;
            font-weight: 700;
            padding: .35rem .6rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            background: rgba(16, 185, 129, 0.15);
            color: #047857;
            position: relative;
        }

        .delta-badge.delta-down {
            background: rgba(248, 113, 113, 0.16);
            color: #b91c1c;
        }

        .sparkline {
            position: relative;
            height: 56px;
            margin-top: .55rem;
        }

        .chart-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            height: 100%;
        }

        .chart-card .card-header {
            background: linear-gradient(135deg, #0ea5e9 0%, #10b981 100%);
            color: #fff;
            border: none;
            padding: 1rem 1.25rem;
        }

        .chart-card .card-body {
            padding: 1rem 1.5rem 1.25rem;
        }

        .chart-area {
            position: relative;
            height: 320px;
        }

        .chart-area.donut {
            height: 300px;
        }

        .badge-muted {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .loading .kpi-number,
        .loading .delta-badge,
        .loading canvas,
        .loading #lastRefreshed {
            color: transparent !important;
            position: relative;
        }

        .loading .kpi-number::after,
        .loading .delta-badge::after,
        .loading canvas::after,
        .loading #lastRefreshed::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 10px;
            background: linear-gradient(90deg, rgba(226, 232, 240, 0.7), rgba(241, 245, 249, 0.9), rgba(226, 232, 240, 0.7));
            animation: shimmer 1.4s infinite;
        }

        canvas.loading-state {
            filter: blur(1px);
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @media (max-width: 991px) {
            .hero-title { font-size: 1.6rem; }
            .filter-toolbar { width: 100%; justify-content: center; }
        }

        @media print {
            .filter-toolbar { display: none; }
            .dashboard-shell { background: #fff; }
            .hero-card, .kpi-card, .chart-card { box-shadow: none !important; }
        }
    </style>

    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
        <div class="hero-card w-100">
            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 p-4 position-relative">
                <div>
                    <p class="eyebrow mb-1">Dashboard Overview</p>
                    <h2 class="hero-title mb-1">Welcome back, {{ Auth::user()->name ?? 'Supervisor' }}</h2>
                    <p class="text-soft mb-0">Live insights with smooth transitions and responsive charts.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="status-dot bg-success"></span>
                    <div class="text-end text-soft">
                        <small class="d-block">Last refreshed</small>
                        <strong id="lastRefreshed" class="text-white d-block">just now</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="filter-toolbar">
            <button class="filter-btn active" data-range="today">Today</button>
            <button class="filter-btn" data-range="week">7 Days</button>
            <button class="filter-btn" data-range="month">30 Days</button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xxl-3 col-md-6">
            <div class="kpi-card gradient-mint position-relative" data-kpi="teachers">
                <div class="kpi-top">
                    <div class="icon-badge bg-white text-success">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <span class="delta-badge delta-up">{{ $teachersDelta ?? '+4.3%' }}</span>
                </div>
                <p class="kpi-label mb-1">Total Teachers</p>
                <div class="d-flex align-items-end justify-content-between gap-2">
                    <div class="kpi-number">{{ $teachersCount ?? '-' }}</div>
                    <small class="text-muted">vs last period</small>
                </div>
                <div class="sparkline">
                    <canvas id="spark-teachers" height="48"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="kpi-card gradient-blue position-relative" data-kpi="students">
                <div class="kpi-top">
                    <div class="icon-badge bg-white text-primary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <span class="delta-badge delta-up">{{ $studentsDelta ?? '+6.1%' }}</span>
                </div>
                <p class="kpi-label mb-1">Total Students</p>
                <div class="d-flex align-items-end justify-content-between gap-2">
                    <div class="kpi-number">{{ $studentsCount ?? '-' }}</div>
                    <small class="text-muted">active this term</small>
                </div>
                <div class="sparkline">
                    <canvas id="spark-students" height="48"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="kpi-card gradient-amber position-relative" data-kpi="present">
                <div class="kpi-top">
                    <div class="icon-badge bg-white text-warning">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span class="delta-badge delta-up">{{ $presentDelta ?? '+2.4%' }}</span>
                </div>
                <p class="kpi-label mb-1">Attendance Present</p>
                <div class="d-flex align-items-end justify-content-between gap-2">
                    <div class="kpi-number">{{ $monthlyAttendanceRatePresent ?? '-' }}%</div>
                    <small class="text-muted">monthly</small>
                </div>
                <div class="sparkline">
                    <canvas id="spark-present" height="48"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6">
            <div class="kpi-card gradient-rose position-relative" data-kpi="absent">
                <div class="kpi-top">
                    <div class="icon-badge bg-white text-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <span class="delta-badge delta-down">{{ $absentDelta ?? '-1.1%' }}</span>
                </div>
                <p class="kpi-label mb-1">Attendance Absent</p>
                <div class="d-flex align-items-end justify-content-between gap-2">
                    <div class="kpi-number">{{ $monthlyAttendanceRateAbsent ?? '-' }}%</div>
                    <small class="text-muted">monthly</small>
                </div>
                <div class="sparkline">
                    <canvas id="spark-absent" height="48"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xxl-8">
            <div class="card chart-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold">Engagement Trend</div>
                        <small class="badge badge-muted">Line - Last period</small>
                    </div>
                    <i class="fas fa-wave-square"></i>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4">
            <div class="card chart-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold">Attendance Mix</div>
                        <small class="badge badge-muted">Doughnut - Distribution</small>
                    </div>
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="card-body">
                    <div class="chart-area donut">
                        <canvas id="doughnutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-12">
            <div class="card chart-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold">Category Comparison</div>
                        <small class="badge badge-muted">Bar - Classes / Teachers / Students</small>
                    </div>
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 340px;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = Array.from(document.querySelectorAll('.filter-btn'));
    const lastRefreshed = document.getElementById('lastRefreshed');

    const sparkConfigs = [
        { id: 'spark-teachers', color: '#10b981' },
        { id: 'spark-students', color: '#0ea5e9' },
        { id: 'spark-present',  color: '#f59e0b' },
        { id: 'spark-absent',   color: '#ef4444' },
    ];
    let sparkCharts = {};

    const baseTeachers = Number(@json($teachersCount ?? 14)) || 0;
    const baseStudents = Number(@json($studentsCount ?? 52)) || 0;
    const baseClasses = Number(@json($classesCount ?? 18)) || 0;
    const basePresent = Number(@json($monthlyAttendanceRatePresent ?? 72)) || 0;
    const baseAbsent = Number(@json($monthlyAttendanceRateAbsent ?? 16)) || 0;
    const deriveLate = (present, absent) => Math.max(0, 100 - (present + absent));

    const defaultRange = 'today';
    filterButtons.forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-range') === defaultRange);
    });

    const sampleSets = {
        today: {
            labels: ['08:00','10:00','12:00','14:00','16:00','18:00'],
            trend: [12, 18, 15, 22, 19, 25],
            barLabels: ['Teachers','Students','Classes','Sessions'],
            bar: [
                baseTeachers,
                baseStudents,
                Math.max(baseClasses, Math.round((baseStudents || 10) / 3)),
                Math.max(1, Math.round((baseClasses || 12) * 0.55))
            ],
            doughnutLabels: ['Present','Absent','Late'],
            doughnut: [
                basePresent,
                baseAbsent,
                deriveLate(basePresent, baseAbsent)
            ],
            sparks: {
                teachers: [3,5,4,6,7,9,8],
                students: [22,26,23,28,31,30,33],
                present: [60,64,62,66,68,70,72],
                absent: [12,10,14,11,9,10,8],
            }
        },
        week: {
            labels: ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'],
            trend: [14, 18, 21, 24, 20, 23, 26],
            barLabels: ['Teachers','Students','Classes','Sessions'],
            bar: [
                Math.max(baseTeachers, baseTeachers + 2),
                Math.max(baseStudents, baseStudents + 6),
                Math.max(baseClasses, baseClasses + 2),
                Math.max(1, Math.round((baseClasses || 14) * 0.7))
            ],
            doughnutLabels: ['Present','Absent','Late'],
            doughnut: [
                basePresent ? Math.min(100, basePresent + 2) : 72,
                baseAbsent ? Math.max(0, baseAbsent - 1) : 16,
                deriveLate(basePresent ? Math.min(100, basePresent + 2) : 72, baseAbsent ? Math.max(0, baseAbsent - 1) : 16)
            ],
            sparks: {
                teachers: [4,6,5,7,8,9,10],
                students: [24,28,26,30,33,34,36],
                present: [65,68,67,70,72,73,75],
                absent: [11,10,12,10,9,9,8],
            }
        },
        month: {
            labels: ['W1','W2','W3','W4'],
            trend: [18, 22, 26, 24],
            barLabels: ['Teachers','Students','Classes','Sessions'],
            bar: [
                Math.max(baseTeachers, baseTeachers + 4),
                Math.max(baseStudents, baseStudents + 10),
                Math.max(baseClasses, baseClasses + 4),
                Math.max(1, Math.round((baseClasses || 16) * 0.85))
            ],
            doughnutLabels: ['Present','Absent','Late'],
            doughnut: [
                basePresent ? Math.min(100, basePresent + 4) : 74,
                baseAbsent ? Math.max(0, baseAbsent - 1) : 15,
                deriveLate(basePresent ? Math.min(100, basePresent + 4) : 74, baseAbsent ? Math.max(0, baseAbsent - 1) : 15)
            ],
            sparks: {
                teachers: [5,7,8,9,11,12,13],
                students: [26,30,32,35,38,40,42],
                present: [66,70,73,75,77,79,80],
                absent: [12,11,10,10,9,8,8],
            }
        }
    };

    const emptySafe = (arr, fallback = [0]) => (Array.isArray(arr) && arr.length ? arr : fallback);

    const lineCtx = document.getElementById('lineChart').getContext('2d');
    const barCtx = document.getElementById('barChart').getContext('2d');
    const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');

    const initialSet = sampleSets[defaultRange];

    const lineChart = new Chart(lineCtx, {
        type: 'line',
        data: { labels: initialSet.labels, datasets: [{
            label: 'Engagement',
            data: initialSet.trend,
            fill: true,
            tension: 0.38,
            borderWidth: 3,
            borderColor: '#0ea5e9',
            backgroundColor: ctx => {
                const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 240);
                gradient.addColorStop(0, 'rgba(14, 165, 233, 0.25)');
                gradient.addColorStop(1, 'rgba(14, 165, 233, 0)');
                return gradient;
            },
            pointRadius: 4.5,
            pointHoverRadius: 6,
        }]},
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 12 }
            },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: 'rgba(148, 163, 184, 0.25)' }, ticks: { precision: 0 } }
            },
            animations: {
                tension: { duration: 800, easing: 'easeOutQuad' },
                y: { duration: 650, easing: 'easeOutQuad' }
            }
        }
    });

    const barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: initialSet.barLabels,
            datasets: [{
                label: 'Volume',
                data: initialSet.bar,
                backgroundColor: ['#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6'],
                borderRadius: 10,
                maxBarThickness: 48,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: 'rgba(148, 163, 184, 0.25)' }, ticks: { precision: 0, beginAtZero: true } }
            },
            animation: { duration: 700, easing: 'easeOutCubic' }
        }
    });

    const doughnutChart = new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels: initialSet.doughnutLabels,
            datasets: [{
                data: initialSet.doughnut,
                backgroundColor: ['#10b981', '#ef4444', '#fbbf24'],
                hoverOffset: 6,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 16 } }
            },
            animation: { duration: 900, easing: 'easeOutQuad' },
            cutout: '68%'
        }
    });

    function buildSparklines(rangeKey) {
        const set = sampleSets[rangeKey] || sampleSets.week;
        sparkConfigs.forEach(cfg => {
            const el = document.getElementById(cfg.id);
            if (!el) return;
            const existing = sparkCharts[cfg.id];
            const data = emptySafe(set.sparks[cfg.id.replace('spark-', '')], [0, 0, 0, 0]);
            if (existing) {
                existing.data.labels = data.map((_, idx) => idx + 1);
                existing.data.datasets[0].data = data;
                existing.update();
                return;
            }
            sparkCharts[cfg.id] = new Chart(el.getContext('2d'), {
                type: 'line',
                data: {
                    labels: data.map((_, idx) => idx + 1),
                    datasets: [{
                        data,
                        borderColor: cfg.color,
                        backgroundColor: cfg.color,
                        borderWidth: 2,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    scales: { x: { display: false }, y: { display: false } },
                    animation: { duration: 500 }
                }
            });
        });
    }

    function setLoadingState(isLoading) {
        const targets = document.querySelectorAll('.kpi-card, .chart-card, #lastRefreshed, canvas');
        targets.forEach(el => el.classList.toggle('loading', isLoading));
        const canvases = document.querySelectorAll('canvas');
        canvases.forEach(c => c.classList.toggle('loading-state', isLoading));
    }

    function updateCharts(rangeKey) {
        const set = sampleSets[rangeKey] || sampleSets.week;

        lineChart.data.labels = emptySafe(set.labels, ['-']);
        lineChart.data.datasets[0].data = emptySafe(set.trend, [0]);
        lineChart.update();

        barChart.data.labels = emptySafe(set.barLabels, ['-']);
        barChart.data.datasets[0].data = emptySafe(set.bar, [0]);
        barChart.update();

        doughnutChart.data.labels = emptySafe(set.doughnutLabels, ['-']);
        doughnutChart.data.datasets[0].data = emptySafe(set.doughnut, [1]);
        doughnutChart.update();

        buildSparklines(rangeKey);
        lastRefreshed.textContent = new Date().toLocaleTimeString();
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (btn.classList.contains('active')) return;
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            setLoadingState(true);
            setTimeout(() => {
                updateCharts(btn.getAttribute('data-range'));
                setLoadingState(false);
            }, 320);
        });
    });

    // Init
    buildSparklines(defaultRange);
    updateCharts(defaultRange);
});
</script>
@endsection

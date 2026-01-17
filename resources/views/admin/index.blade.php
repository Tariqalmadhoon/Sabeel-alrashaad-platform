@extends('admin.master')
@section('title', __('dashboard.title'))

@section('content')
<style>
    :root {
        --admin-green: #059669;
        --admin-green-100: #e8f5ef;
        --admin-green-200: #c8e6db;
        --admin-green-700: #0f766e;
        --admin-gray-50: #f8fafc;
        --admin-gray-100: #eef2f7;
        --admin-gray-400: #94a3b8;
        --admin-text: #0f172a;
    }


    body{

    }




    /* Tabs */
    .nav-tabs .nav-link {
        color: var(--admin-green);
        border: none;
        border-radius: 10px 10px 0 0;
        margin: 0 5px;
        padding: 10px 20px;
        transition: all 0.3s ease;

    }

    .nav-tabs .nav-link:hover {
        background-color: var(--admin-green);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
    }

    .nav-tabs .nav-link.active {
        background-color: var(--admin-green);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
    }

    .nav-tabs .nav-link.disabled {
        color: #adb5bd;
        background-color: #f8f9fa;
        cursor: not-allowed;
    }

    /* === Modern stat cards === */
    .stat-card {
        background: #fff;
        border: 1px solid var(--admin-gray-100);
        border-radius: 16px;
        padding: 20px 18px;
        box-shadow: 0 12px 32px rgba(5, 150, 105, 0.08);
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        overflow: hidden;
        transition: transform 0.35s ease, box-shadow 0.35s ease;
        height: 100%;
        min-height: 120px;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(5, 150, 105, 0.08), rgba(16, 185, 129, 0.05));
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(5, 150, 105, 0.14);
    }

    .stat-card:hover::after {
        opacity: 1;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #ecfdf3, #c8e6db);
        color: var(--admin-green);
        font-size: 24px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
        position: relative;
        z-index: 1;
    }

    .stat-meta {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .stat-meta p {
        margin: 0;
        color: var(--admin-gray-400);
        font-size: 13px;
        letter-spacing: 0.2px;
    }

    .stat-meta h3 {
        margin: 4px 0 2px;
        color: var(--admin-text);
        font-weight: 700;
        font-size: 28px;
        line-height: 1.1;
    }

    .stat-meta small {
        color: var(--admin-gray-400);
    }

    .stat-pill {
        position: absolute;
        right: 14px;
        top: 14px;
        background: rgba(5, 150, 105, 0.12);
        color: var(--admin-green);
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        z-index: 1;
    }

    /* === Chart cards === */
    .chart-card {
        background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
        border: 1px solid var(--admin-gray-100);
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 12px 32px rgba(5, 150, 105, 0.08);
        position: relative;
        overflow: hidden;
        height: 100%;
        transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .chart-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 46px rgba(5, 150, 105, 0.12);
    }

    .chart-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .chart-header .title-stack {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .chart-header .eyebrow {
        text-transform: uppercase;
        letter-spacing: 0.7px;
        font-size: 11px;
        color: var(--admin-gray-400);
        margin: 0;
    }

    .chart-header h5 {
        margin: 2px 0 0;
        color: var(--admin-text);
        font-weight: 700;
    }

    .chip {
        background: var(--admin-green-100);
        color: var(--admin-green);
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .chip .pulse {
        width: 8px;
        height: 8px;
        background: var(--admin-green);
        border-radius: 999px;
        position: relative;
        box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.4);
        animation: pulse 2s infinite;
    }

    .chart-holder {
        position: relative;
        min-height: 270px;
        display: grid;
        align-items: center;
    }

    .chart-holder canvas {
        width: 100% !important;
        height: 100% !important;
        opacity: 0;
        transition: opacity 0.45s ease;
    }

    .chart-holder.loaded canvas {
        opacity: 1;
    }

    .chart-holder.bar-compact {
        min-height: 220px;
    }

    .bar-chart-wrap {
        width: 100%;
        max-width: 880px;
        margin: 0 auto;
    }
    .chart-skeleton {
        position: absolute;
        inset: 0;
        border-radius: 14px;
        background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 37%, #f3f4f6 63%);
        background-size: 400% 100%;
        animation: shimmer 1.4s ease infinite;
    }

    .chart-holder.loaded .chart-skeleton {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .mini-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .mini-legend span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: var(--admin-text);
        background: #fff;
        border: 1px solid var(--admin-gray-100);
        border-radius: 999px;
        padding: 6px 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }

    .mini-legend .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    /* Animation helpers */
    [data-animate] {
        opacity: 0;
        transform: translateY(14px);
        transition: all 0.65s ease;
    }

    [data-animate].visible {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes shimmer {
        0% {
            background-position: -400px 0;
        }
        100% {
            background-position: 400px 0;
        }
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.35);
        }
        70% {
            box-shadow: 0 0 0 12px rgba(5, 150, 105, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(5, 150, 105, 0);
        }
    }

    /* === Table polish === */
    .modern-table-card {
        border-radius: 18px;
        border: 1px solid var(--admin-gray-100);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.06);
    }

    .center-aligned-table {
        text-align: left;
    }

    .center-aligned-table th {
        background: #f5fbf7;
        color: var(--admin-text);
        font-weight: 600;
        font-size: 12.5px;
        letter-spacing: 0.2px;
        padding: 12px 10px;
        border-bottom: 1px solid var(--admin-gray-100);
        vertical-align: middle;
    }

    .center-aligned-table td {
        padding: 12px 10px;
        color: #334155;
        vertical-align: middle;
    }

    .center-aligned-table tbody tr {
        transition: background 0.25s ease;
    }

    .center-aligned-table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-time {
        letter-spacing: 0.2px;
    }

    /* === RTL/LTR alignment === */
    .dashboard-wrapper[dir="rtl"] .stat-card {
        flex-direction: row-reverse;
    }

    .dashboard-wrapper[dir="rtl"] .stat-pill {
        right: auto;
        left: 14px;
    }

    .dashboard-wrapper[dir="rtl"] .stat-meta,
    .dashboard-wrapper[dir="rtl"] .chart-header {
        text-align: right;
    }

    .dashboard-wrapper[dir="rtl"] .chart-header .eyebrow {
        text-transform: none;
    }

    .dashboard-wrapper[dir="rtl"] .mini-legend {
        justify-content: flex-end;
    }

    .dashboard-wrapper[dir="rtl"] .center-aligned-table {
        text-align: right !important;
    }

    .dashboard-wrapper[dir="rtl"] .nav-tabs {
        justify-content: flex-end;
    }

    @media (max-width: 767px) {
        .stat-card {
            min-height: 110px;
        }

        .chart-holder {
            min-height: 240px;
        }

        .chart-holder.bar-compact {
            min-height: 210px;
        }
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

@php
    use Carbon\Carbon;

    // === Locale helpers for bilingual UI ===
    $locale = app()->getLocale();
    $isRtl = \Illuminate\Support\Str::startsWith($locale, 'ar');
    Carbon::setLocale($locale);

    $naLabel = __('dashboard.general.na');
    $noDataLabel = __('dashboard.general.no_data');

    $statusLabelMap = [
        'active' => __('dashboard.status.active'),
        'inactive' => __('dashboard.status.inactive'),
        'pending' => __('dashboard.status.pending'),
        'completed' => __('dashboard.status.completed'),
    ];
    $statusFallbackLabel = __('dashboard.status.other');
    $statusUnknownLabel = __('dashboard.status.unknown');

    $centersCount = \App\Models\Center::count();
    $groupsCount = \App\Models\Group::count();
    $studentsCount = \App\Models\Enrollment::count();
    $teachersCount = \App\Models\User::where('role', 'teacher')->count();

    // Line chart: growth over time (last 8 months, falls back to empty trend when data is missing)
    $enrollmentTimeline = \App\Models\Enrollment::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
        ->groupBy('ym')
        ->orderBy('ym')
        ->take(8)
        ->get();

    $lineLabels = $enrollmentTimeline->isNotEmpty()
        ? $enrollmentTimeline->map(fn ($row) => Carbon::createFromFormat('Y-m', $row->ym)->locale($locale)->translatedFormat('M Y'))->toArray()
        : collect(range(5, 0))->map(fn ($i) => now()->subMonths(5 - $i)->locale($locale)->translatedFormat('M Y'))->toArray();

    $lineData = $enrollmentTimeline->isNotEmpty()
        ? $enrollmentTimeline->pluck('total')->toArray()
        : array_fill(0, count($lineLabels), 0);

    // Bar chart: distribution by center (top 6), with safe fallback when no data is available
    $centerDistribution = \App\Models\Group::select('center_id')
        ->selectRaw('COUNT(*) as total')
        ->with('center')
        ->groupBy('center_id')
        ->orderByDesc('total')
        ->take(6)
        ->get();

    $barLabels = $centerDistribution->map(
        fn ($row) => $row->center->name
            ?? ($row->center_id
                ? __('dashboard.centers.center_id', ['id' => $row->center_id])
                : __('dashboard.centers.unassigned'))
    );
    $barData = $centerDistribution->pluck('total');
    if ($barLabels->isEmpty()) {
        $barLabels = collect([$noDataLabel]);
        $barData = collect([0]);
    }

    // Doughnut chart: enrollment statuses, fallback to neutral labels when data is absent
    $statusBreakdown = \App\Models\Enrollment::select('status')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('status')
        ->get();

    $statusLabels = $statusBreakdown->map(
        fn ($row) => $row->status
            ? ($statusLabelMap[$row->status] ?? $statusFallbackLabel)
            : $statusUnknownLabel
    );
    $statusData = $statusBreakdown->pluck('total');
    if ($statusLabels->isEmpty()) {
        $statusLabels = collect([
            $statusLabelMap['active'],
            $statusLabelMap['pending'],
            $statusFallbackLabel
        ]);
        $statusData = collect([0, 0, 0]);
    }

    $barLabels = $barLabels->values();
    $barData = $barData->values();
    $statusLabels = $statusLabels->values();
    $statusData = $statusData->values();

    $tooltipTemplates = [
        'enrollments' => __('dashboard.charts.tooltips.enrollments', ['value' => ':value']),
        'groups' => __('dashboard.charts.tooltips.groups', ['value' => ':value']),
        'status' => __('dashboard.charts.tooltips.status', [
            'label' => ':label',
            'value' => ':value',
            'percent' => ':percent'
        ]),
    ];

    $chartText = [
        'total' => __('dashboard.charts.total_label'),
        'enrollments' => __('dashboard.charts.enrollments_label'),
        'groupsPerCenter' => __('dashboard.charts.groups_per_center'),
    ];
@endphp

<div class="dashboard-wrapper" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
{{-- === Stats Cards === --}}
<div class="row g-3 mb-3 align-items-stretch">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" data-animate>
            <span class="stat-pill">{{ __('dashboard.stats.centers') }}</span>
            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-meta">
                <p>{{ __('dashboard.stats.centers_desc') }}</p>
                <h3 data-count-target="{{ $centersCount }}">0</h3>
                <small>{{ __('dashboard.stats.updated_live') }}</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" data-animate>
            <span class="stat-pill">{{ __('dashboard.stats.groups') }}</span>
            <div class="stat-icon">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div class="stat-meta">
                <p>{{ __('dashboard.stats.groups_desc') }}</p>
                <h3 data-count-target="{{ $groupsCount }}">0</h3>
                <small>{{ __('dashboard.stats.live_distribution') }}</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" data-animate>
            <span class="stat-pill">{{ __('dashboard.stats.enrollments') }}</span>
            <div class="stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-meta">
                <p>{{ __('dashboard.stats.enrollments_desc') }}</p>
                <h3 data-count-target="{{ $studentsCount }}">0</h3>
                <small>{{ __('dashboard.stats.rolling_total') }}</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" data-animate>
            <span class="stat-pill">{{ __('dashboard.stats.teachers') }}</span>
            <div class="stat-icon">
                <i class="bi bi-mortarboard"></i>
            </div>
            <div class="stat-meta">
                <p>{{ __('dashboard.stats.teachers_desc') }}</p>
                <h3 data-count-target="{{ $teachersCount }}">0</h3>
                <small>{{ __('dashboard.stats.staffing_now') }}</small>
            </div>
        </div>
    </div>
</div>

{{-- === Charts === --}}
<div class="row g-3 mb-4 charts-row">
    <div class="col-xl-8">
        <div class="chart-card" data-animate>
            <div class="chart-header">
                <div class="title-stack">
                    <p class="eyebrow">{{ __('dashboard.charts.line.eyebrow') }}</p>
                    <h5>{{ __('dashboard.charts.line.title') }}</h5>
                </div>
                <span class="chip"><span class="pulse"></span>{{ __('dashboard.badges.live') }}</span>
            </div>
            <div class="chart-holder" id="lineChartHolder">
                <div class="chart-skeleton"></div>
                <canvas id="growthLineChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="chart-card h-100" data-animate>
            <div class="chart-header">
                <div class="title-stack">
                    <p class="eyebrow">{{ __('dashboard.charts.doughnut.eyebrow') }}</p>
                    <h5>{{ __('dashboard.charts.doughnut.title') }}</h5>
                </div>
                <span class="chip">{{ __('dashboard.badges.percent_split') }}</span>
            </div>
            <div class="chart-holder" id="doughnutChartHolder">
                <div class="chart-skeleton"></div>
                <canvas id="enrollmentDoughnutChart"></canvas>
            </div>
            <div class="mini-legend">
                @foreach($statusLabels as $index => $label)
                    <span>
                        <span class="dot" style="background: hsla({{ 140 + ($index * 18) }}, 55%, 45%, 1);"></span>
                        {{ $label }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="chart-card" data-animate>
            <div class="chart-header">
                <div class="title-stack">
                    <p class="eyebrow">{{ __('dashboard.charts.bar.eyebrow') }}</p>
                    <h5>{{ __('dashboard.charts.bar.title') }}</h5>
                </div>
                <span class="chip">{{ __('dashboard.badges.top_6') }}</span>
            </div>
            <div class="bar-chart-wrap">
                <div class="chart-holder bar-compact" id="barChartHolder">
                    <div class="chart-skeleton"></div>
                    <canvas id="distributionBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- === Data Tables === --}}
<div class="row">
    <div style="height: 400px;" class="col-xl-12 mb-30">
        <div class="card card-statistics h-100 modern-table-card">
            <div class="card-body">
                <div class="tab nav-border" style="position: relative;">
                    <div class="d-block d-md-flex justify-content-between">
                        <div class="d-block w-100">
                            <h5 style="font-family: 'Cairo', sans-serif" class="card-title">
                                {{ __('dashboard.tables.latest_updates') }}
                            </h5>
                        </div>
                        <div class="d-block d-md-flex">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link" id="centers-tab" data-toggle="tab" href="#centers"
                                       role="tab" aria-controls="centers" aria-selected="false">
                                        {{ __('dashboard.tabs.centers') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="groups-tab" data-toggle="tab" href="#groups" role="tab"
                                       aria-controls="groups" aria-selected="false">
                                        {{ __('dashboard.tabs.groups') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="teachers-tab" data-toggle="tab" href="#teachers"
                                       role="tab" aria-controls="teachers" aria-selected="false">
                                        {{ __('dashboard.tabs.teachers') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" id="students-tab" data-toggle="tab" href="#students"
                                       role="tab" aria-controls="students" aria-selected="true">
                                        {{ __('dashboard.tabs.students') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="tab-content" id="myTabContent">

                        {{-- students Table --}}
                        <div class="tab-pane fade active show" id="students" role="tabpanel" aria-labelledby="students-tab">
                            <div class="table-responsive mt-15">
                                <table class="table center-aligned-table table-hover mb-0">
                                    <thead>
                                    <tr class="table-light">
                                        <th>{{ __('dashboard.tables.students.index') }}</th>
                                        <th>{{ __('dashboard.tables.students.student_name') }}</th>
                                        <th>{{ __('dashboard.tables.students.group_name') }}</th>
                                        <th>{{ __('dashboard.tables.students.enrollment_date') }}</th>
                                        <th>{{ __('dashboard.tables.students.status') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse(\App\Models\Enrollment::latest()->take(5)->get() as $student)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $student->student?->name ?? $naLabel }}</td>
                                            <td>{{ $student->group?->name ?? $naLabel }}</td>
                                            <td>{{ $student->enrollment_date ?? $naLabel }}</td>
                                            <td>
                                                @php
                                                    $status = $student->status ?? null;
                                                    $statusLabel = $status
                                                        ? ($statusLabelMap[$status] ?? $statusFallbackLabel)
                                                        : $statusUnknownLabel;
                                                @endphp
                                                @if ($status === 'active')
                                                    <span class="badge badge-pill badge-success">{{ $statusLabel }}</span>
                                                @elseif($status)
                                                    <span class="badge badge-pill badge-danger">{{ $statusLabel }}</span>
                                                @else
                                                    <span class="badge badge-pill badge-secondary">{{ $statusLabel }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="alert-danger" colspan="5">{{ __('dashboard.tables.empty') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- teachers Table --}}
                        <div class="tab-pane fade" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                            <div class="table-responsive mt-15">
                                <table class="table center-aligned-table table-hover mb-0">
                                    <thead>
                                    <tr class="table-light">
                                        <th>{{ __('dashboard.tables.teachers.index') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.name') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.email') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.phone') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.birth_date') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.address') }}</th>
                                        <th>{{ __('dashboard.tables.teachers.created_at') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse(\App\Models\User::where('role','teacher')->latest()->take(5)->get() as $teacher)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $teacher->name ?? $naLabel }}</td>
                                            <td>
                                                <i class="bi bi-envelope-at"></i>
                                                {{ $teacher->email ?? $naLabel }}
                                            </td>
                                            <td>
                                                @if(!empty($teacher->phone))
                                                    <i class="bi bi-telephone-fill"></i> {{ $teacher->phone }}
                                                @else
                                                    {{ __('dashboard.teachers.no_phone') }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($teacher->birth_date))
                                                    <i class="bi bi-calendar3"></i>{{ $teacher->birth_date }}
                                                @else
                                                    {{ __('dashboard.teachers.no_birth_date') }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($teacher->address))
                                                    <i class="bi bi-geo-alt-fill"></i>{{ $teacher->address }}
                                                @else
                                                    {{ __('dashboard.teachers.no_address') }}
                                                @endif
                                            </td>
                                            <td class="text-success">
                                                {{ $teacher->created_at ? $teacher->created_at : $naLabel }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="alert-danger" colspan="7">{{ __('dashboard.tables.empty') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- centers Table --}}
                        <div class="tab-pane fade" id="centers" role="tabpanel" aria-labelledby="centers-tab">
                            <div class="table-responsive mt-15">
                                <table class="table center-aligned-table table-hover mb-0">
                                    <thead>
                                    <tr class="table-light">
                                        <th>{{ __('dashboard.tables.centers.index') }}</th>
                                        <th>{{ __('dashboard.tables.centers.name') }}</th>
                                        <th>{{ __('dashboard.tables.centers.supervisor') }}</th>
                                        <th>{{ __('dashboard.tables.centers.location') }}</th>
                                        <th>{{ __('dashboard.tables.centers.description') }}</th>
                                        <th>{{ __('dashboard.tables.centers.contact_phone') }}</th>
                                        <th>{{ __('dashboard.tables.centers.contact_email') }}</th>
                                        <th>{{ __('dashboard.tables.centers.opening_time') }}</th>
                                        <th>{{ __('dashboard.tables.centers.closing_time') }}</th>
                                        <th>{{ __('dashboard.tables.centers.created_at') }}</th>
                                        <th>{{ __('dashboard.tables.centers.updated_at') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse(\App\Models\Center::latest()->take(5)->get() as $center)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td class="text-success fw-bold">{{ $center->name ?? $naLabel }}</td>
                                            <td class="text-success fw-bold">
                                                {{ $center->supervisor?->name ?? __('dashboard.centers.no_supervisor') }}
                                            </td>
                                            <td>{{ $center->location ?? $naLabel }}</td>
                                            <td>
                                                {{ $center->description
                                                    ? \Illuminate\Support\Str::limit($center->description, 40)
                                                    : $naLabel }}
                                            </td>
                                            <td>
                                                @if(!empty($center->contact_phone))
                                                    <i class="bi bi-telephone-fill"></i> {{ $center->contact_phone }}
                                                @else
                                                    {{ $naLabel }}
                                                @endif
                                            </td>
                                            <td>
                                                @if(!empty($center->contact_email))
                                                    <i class="bi bi-envelope-at"></i> {{ $center->contact_email }}
                                                @else
                                                    {{ $naLabel }}
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-success badge-time" style="color:white;">
                                                    {{ $center->opening_time ?? $naLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger badge-time" style="color:white;">
                                                    {{ $center->closing_time ?? $naLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $center->created_at
                                                    ? \Carbon\Carbon::parse($center->created_at)->format('Y-m-d H:i')
                                                    : $naLabel }}
                                            </td>
                                            <td>
                                                {{ $center->updated_at
                                                    ? \Carbon\Carbon::parse($center->updated_at)->diffForHumans()
                                                    : $naLabel }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="alert-danger" colspan="11">{{ __('dashboard.tables.empty') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- groups Table --}}
                        <div class="tab-pane fade" id="groups" role="tabpanel" aria-labelledby="groups-tab">
                            <div class="table-responsive mt-15">
                                <table class="table center-aligned-table table-hover mb-0">
                                    <thead>
                                    <tr class="table-light">
                                        <th>{{ __('dashboard.tables.groups.index') }}</th>
                                        <th>{{ __('dashboard.tables.groups.name') }}</th>
                                        <th>{{ __('dashboard.tables.groups.center') }}</th>
                                        <th>{{ __('dashboard.tables.groups.supervisor') }}</th>
                                        <th>{{ __('dashboard.tables.groups.teacher') }}</th>
                                        <th>{{ __('dashboard.tables.groups.level') }}</th>
                                        <th>{{ __('dashboard.tables.groups.start_time') }}</th>
                                        <th>{{ __('dashboard.tables.groups.end_time') }}</th>
                                        <th>{{ __('dashboard.tables.groups.days') }}</th>
                                        <th>{{ __('dashboard.tables.groups.created_at') }}</th>
                                        <th>{{ __('dashboard.tables.groups.updated_at') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse(\App\Models\Group::latest()->take(10)->get() as $group)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td class="fw-bold text-green">{{ $group->name ?? $naLabel }}</td>
                                            <td>{{ $group->center?->name ?? $naLabel }}</td>
                                            <td>{{ $group->center?->supervisor?->name ?? $naLabel }}</td>
                                            <td>{{ $group->teacher?->name ?? $naLabel }}</td>
                                            <td>{{ $group->level ?? $naLabel }}</td>
                                            <td>
                                                <span class="badge bg-success text-white">
                                                    {{ $group->start_time ?? $naLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger text-white">
                                                    {{ $group->end_time ?? $naLabel }}
                                                </span>
                                            </td>
                                            <td>{{ $group->days ?? $naLabel }}</td>
                                            <td>
                                                {{ $group->created_at
                                                    ? \Carbon\Carbon::parse($group->created_at)->format('Y-m-d H:i')
                                                    : $naLabel }}
                                            </td>
                                            <td>
                                                {{ $group->updated_at
                                                    ? \Carbon\Carbon::parse($group->updated_at)->diffForHumans()
                                                    : $naLabel }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="alert-danger" colspan="11">{{ __('dashboard.tables.empty') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div> {{-- /tab-content --}}
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Localized chart text + RTL-aware tooltips
        const locale = @json($locale);
        const isRtl = @json($isRtl);
        const lineLabels = @json($lineLabels);
        const lineData = @json($lineData);
        const barLabels = @json($barLabels);
        const barData = @json($barData);
        const statusLabels = @json($statusLabels);
        const statusData = @json($statusData);
        const palette = ['#059669', '#0f766e', '#10b981', '#34d399', '#16a34a', '#22c55e', '#99f6e4'];
        const tooltipTemplates = @json($tooltipTemplates);
        const chartText = @json($chartText);

        const barWrap = document.querySelector('.bar-chart-wrap');
        if (barWrap) {
            const minWidth = 360;
            const perBar = 120;
            const targetWidth = Math.min(880, Math.max(minWidth, barLabels.length * perBar));
            barWrap.style.maxWidth = `${targetWidth}px`;
        }

        const applyTemplate = (template, replacements) => {
            return Object.keys(replacements).reduce((result, key) => {
                return result.replace(`:${key}`, replacements[key]);
            }, template);
        };

        const formatNumber = (value) => Number(value || 0).toLocaleString(locale);

        const tooltipBase = {
            backgroundColor: '#0f172a',
            rtl: isRtl,
            textDirection: isRtl ? 'rtl' : 'ltr',
            bodyAlign: isRtl ? 'right' : 'left',
            titleAlign: isRtl ? 'right' : 'left',
            displayColors: false
        };

        const markLoaded = (holderId) => {
            const el = document.getElementById(holderId);
            if (el) {
                el.classList.add('loaded');
            }
        };

        const animateCounts = () => {
            document.querySelectorAll('[data-count-target]').forEach((el) => {
                const target = Number(el.dataset.countTarget) || 0;
                const duration = 1500;
                const start = performance.now();
                const step = (timestamp) => {
                    const progress = Math.min((timestamp - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(eased * target).toLocaleString(locale);
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    }
                };
                requestAnimationFrame(step);
            });
        };

        const doughnutCenterText = {
            id: 'doughnutCenterText',
            afterDraw(chart) {
                const {ctx} = chart;
                const total = chart.data.datasets[0].data.reduce((acc, val) => acc + Number(val || 0), 0);
                const value = formatNumber(total);
                ctx.save();
                ctx.font = '600 18px sans-serif';
                ctx.fillStyle = '#0f172a';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                const x = chart.getDatasetMeta(0).data[0]?.x || chart.width / 2;
                const y = chart.getDatasetMeta(0).data[0]?.y || chart.height / 2;
                ctx.fillText(value, x, y - 6);
                ctx.font = '12px sans-serif';
                ctx.fillStyle = '#6b7280';
                ctx.fillText(chartText.total, x, y + 12);
                ctx.restore();
            }
        };

        const initCharts = () => {
            const lineCtx = document.getElementById('growthLineChart')?.getContext('2d');
            if (lineCtx) {
                const gradient = lineCtx.createLinearGradient(0, 0, 0, 320);
                gradient.addColorStop(0, 'rgba(5, 150, 105, 0.24)');
                gradient.addColorStop(1, 'rgba(5, 150, 105, 0.02)');
                new Chart(lineCtx, {
                    type: 'line',
                    data: {
                        labels: lineLabels,
                        datasets: [{
                            label: chartText.enrollments,
                            data: lineData,
                            tension: 0.35,
                            borderColor: '#059669',
                            backgroundColor: gradient,
                            fill: true,
                            borderWidth: 3,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#059669'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        locale: locale,
                        animation: {
                            duration: 1500,
                            easing: 'easeOutQuart'
                        },
                        plugins: {
                            legend: {display: false},
                            tooltip: {
                                ...tooltipBase,
                                callbacks: {
                                    label: (ctx) => applyTemplate(tooltipTemplates.enrollments, {
                                        value: formatNumber(ctx.parsed.y)
                                    })
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {display: false},
                                ticks: {
                                    color: '#475569',
                                    maxRotation: 0,
                                    autoSkipPadding: 16
                                }
                            },
                            y: {
                                beginAtZero: true,
                                position: isRtl ? 'right' : 'left',
                                grid: {color: 'rgba(5, 150, 105, 0.08)'},
                                ticks: {
                                    color: '#475569',
                                    align: isRtl ? 'end' : 'start',
                                    padding: 6,
                                    callback: (value) => formatNumber(value)
                                }
                            }
                        }
                    }
                });
                markLoaded('lineChartHolder');
            }

            const doughnutCtx = document.getElementById('enrollmentDoughnutChart')?.getContext('2d');
            if (doughnutCtx) {
                new Chart(doughnutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusData,
                            backgroundColor: statusLabels.map((_, idx) => palette[idx % palette.length]),
                            borderWidth: 2,
                            borderColor: '#fff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        locale: locale,
                        cutout: '65%',
                        animation: {
                            duration: 1400,
                            easing: 'easeOutCubic'
                        },
                        plugins: {
                            legend: {display: false},
                            tooltip: {
                                ...tooltipBase,
                                callbacks: {
                                    label: (ctx) => {
                                        const total = ctx.dataset.data.reduce((acc, val) => acc + Number(val || 0), 0);
                                        const current = Number(ctx.parsed) || 0;
                                        const percent = total ? ((current / total) * 100).toFixed(1) : '0';
                                        return applyTemplate(tooltipTemplates.status, {
                                            label: ctx.label,
                                            value: formatNumber(current),
                                            percent: percent
                                        });
                                    }
                                }
                            }
                        }
                    },
                    plugins: [doughnutCenterText]
                });
                markLoaded('doughnutChartHolder');
            }

            const barCtx = document.getElementById('distributionBarChart')?.getContext('2d');
            if (barCtx) {
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: barLabels,
                        datasets: [{
                            label: chartText.groupsPerCenter,
                            data: barData,
                            backgroundColor: barLabels.map((_, idx) => palette[idx % palette.length]),
                            borderRadius: 8,
                            borderSkipped: false,
                            barThickness: 18,
                            maxBarThickness: 24,
                            categoryPercentage: 0.6,
                            barPercentage: 0.55
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        locale: locale,
                        animation: {
                            duration: 1300,
                            easing: 'easeOutCubic'
                        },
                        layout: {
                            padding: {left: 8, right: 8, top: 4, bottom: 0}
                        },
                        plugins: {
                            legend: {display: false},
                            tooltip: {
                                ...tooltipBase,
                                callbacks: {
                                    label: (ctx) => applyTemplate(tooltipTemplates.groups, {
                                        value: formatNumber(ctx.parsed.y)
                                    })
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {display: false},
                                ticks: {
                                    color: '#475569',
                                    maxRotation: 0,
                                    autoSkipPadding: 12
                                }
                            },
                            y: {
                                beginAtZero: true,
                                position: isRtl ? 'right' : 'left',
                                grid: {color: 'rgba(5, 150, 105, 0.08)'},
                                ticks: {
                                    color: '#475569',
                                    align: isRtl ? 'end' : 'start',
                                    padding: 6,
                                    callback: (value) => formatNumber(value)
                                }
                            }
                        }
                    }
                });
                markLoaded('barChartHolder');
            }
        };

        const startAnimations = () => {
            document.querySelectorAll('[data-animate]').forEach((el, index) => {
                setTimeout(() => el.classList.add('visible'), index * 120);
            });
        };

        // Lazy start for smoother load
        setTimeout(() => {
            initCharts();
            animateCounts();
            startAnimations();
        }, 250);
    });
</script>
@endsection



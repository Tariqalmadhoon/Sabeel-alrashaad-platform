@extends('teacher.master')
@section('title','عرض التقرير')

@section('css')
<style>
    /* رأس التقرير مع تدرج أخضر */
    .report-header {
        background: #26b45a;
        color: #fff;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .report-header h3 {
        margin: 0;
        font-weight: 700;
    }
    .report-meta {
        font-size: .9rem;
        margin-top: 10px;
    }
    .report-meta span {
        margin-left: 15px;
    }

    /* بطاقات المحتوى */
    .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    .card-header {
        background: #f8f9fa;
        font-weight: 600;
    }
    .report-body {
        white-space: pre-line;
        line-height: 1.8;
        font-size: 1rem;
    }

    /* بادجات الحالات */
    .badge-pending{background:#fff3cd;color:#8a6d3b}
    .badge-approved{background:#d1e7dd;color:#0f5132}
    .badge-rejected{background:#f8d7da;color:#842029}
</style>
@endsection

@section('content')
<div class="container mt-4">

    {{-- رأس التقرير --}}
    <div class="report-header d-flex justify-content-between align-items-center">
        <div>
            <h3>{{ $report->title }}</h3>
            <div class="report-meta">
                <span><i class="bi bi-building"></i> {{ $report->center->name ?? '—' }}</span>
                <span><i class="bi bi-people"></i> {{ $report->group->name ?? '—' }}</span>
                <span><i class="bi bi-calendar-event"></i> {{ optional($report->submitted_at)->format('Y-m-d') }}</span>
            </div>
        </div>
        <a href="{{ route('teacher.reports.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-right-circle"></i> رجوع
        </a>
    </div>

    {{-- معلومات إضافية عن النوع والحالة --}}
    <div class="mb-3">
        <span class="badge bg-light text-dark">{{ strtoupper($report->type) }}</span>
        @if($report->status=='pending')
            <span class="badge badge-pending">قيد المراجعة</span>
        @elseif($report->status=='approved')
            <span class="badge badge-approved">معتمد</span>
        @else
            <span class="badge badge-rejected">مرفوض</span>
        @endif
    </div>

    {{-- نص التقرير --}}
    <div class="card">
        <div class="card-header">📝 نص التقرير</div>
        <div class="card-body report-body">
            {{ $report->body ?? '—' }}
        </div>
    </div>

    {{-- ملاحظات المشرف --}}
    @if($report->review_notes)
    <div class="card border-danger">
        <div class="card-header text-danger">📌 ملاحظات المشرف</div>
        <div class="card-body">
            {{ $report->review_notes }}
        </div>
    </div>
    @endif

    {{-- بيانات الاعتماد --}}
    @if($report->status!='pending')
    <div class="text-muted small mt-2">
        <i class="bi bi-person-check"></i> المشرف: {{ $report->supervisor->name ?? '—' }} <br>
        <i class="bi bi-clock-history"></i> {{ optional($report->reviewed_at)->format('Y-m-d H:i') }}
    </div>
    @endif

</div>
@endsection

@extends('supervisor.master')

@section('content')

@section('title', 'سجلات الحضور')
<style>
        :root {
            --primary-color: #16A34A;
            --primary-dark: #128a46;
            --text-dark: #1a1a1a;
            --text-light: #ffffff;
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
            font-size: 1.05rem;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            background: white;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--primary-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .table-wrap {
            overflow: auto;
            border-radius: 12px;
        }

        .table {
            width: 100%;
            font-size: 1rem;
            min-width: 1100px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 18px 14px;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .table tbody td {
            padding: 16px 14px;
            vertical-align: middle;
            background: #fff;
            border-top: 1px solid #eaeaea;
            font-size: 1rem;
        }

        .table tbody tr:hover td {
            background: #f3fdf7;
        }

        .badge-time {
            font-size: 0.9rem;
            padding: 0.5em 1em;
            font-weight: 600;
            border-radius: 30px;
        }

        .badge-start {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-end {
            background: #ffebee;
            color: #d32f2f;
        }

        .level-badge {
            background: #ede7f6;
            color: #5e35b1;
            padding: .4em .8em;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: none;
            font-size: 1.2rem;
            transition: all .2s ease;
        }

        .btn-edit {
            background: #bbdefb;
            color: #0d47a1;
        }

        .btn-delete {
            background: #ffcdd2;
            color: #b71c1c;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }

        .action-btns {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn-success{
            background-color: #16A34A;
        }

        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .table-toolbar input {
            font-size: 1rem;
            padding: .6em .8em;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-row-animation {
            animation: fadeIn .5s ease both;
        }
    </style>

<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<h3 class="page-title">سجلات الحضور</h3>
    <div class="card-header py-3 d-flex justify-content-end align-items-center">
        
        <a href="{{ route('supervisor.attendances.create') }}" class="btn btn-success mb-3">
            إضافة حضور
        </a>
    </div>

    @if($attendances->count() === 0)
        <div class="alert alert-info mb-0">لا توجد سجلات حضور بعد.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr class="text-nowrap">
                        <th>التاريخ</th>
                        <th>المركز</th>
                        <th>المجموعة</th>
                        <th>الطالب</th>
                        <th>الحالة</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $a)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($a->date)->format('Y-m-d') }}</td>
                            <td>{{ optional($a->group->center)->name }}</td>
                            <td>{{ optional($a->group)->name }}</td>
                            <td>{{ optional($a->student)->name }}</td>
                            <td>
                                @php
                                    $labels = [
                                        'present' => 'حاضر',
                                        'absent'  => 'غائب',
                                        'late'    => 'متأخر',
                                        'excused' => 'بعذر'
                                    ];
                                @endphp
                                <span class="badge bg-{{ [
                                        'present' => 'success',
                                        'absent'  => 'danger',
                                        'late'    => 'warning',
                                        'excused' => 'secondary'
                                    ][$a->status] ?? 'light' }}">
                                    {{ $labels[$a->status] ?? $a->status }}
                                </span>
                            </td>
                            <td class="text-break" style="max-width: 380px;">
                                {{ $a->notes }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            {{ $attendances->links() }}
        </div>
    @endif
</div>


@endsection

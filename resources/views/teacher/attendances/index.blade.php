@extends('teacher.master')

@section('title', 'سجلات الحضور (المعلّم)')

@section('content')
<style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: rgba(var(--teacher-green-rgb), 0.04);
        }

        /* Table Hover Effect */
        .table-hover tbody tr:hover {
            background-color: rgba(var(--teacher-green-rgb), 0.08) !important;
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Badge Styles */
        .badge {
            font-size: 0.8rem;
            padding: 0.35em 0.65em;
            border-radius: 12px;
            font-weight: 500;
        }

        /* Card Styling */
        .card {
            box-shadow: 0 4px 12px rgba(var(--teacher-green-rgb), 0.12);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Header Style for Card */
        .card-header {
            background: var(--teacher-green-gradient);
            color: white;
            border-bottom: none;

        }

        /* Button Hover Effect */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(var(--teacher-green-rgb), 0.2);
            transition: 0.3s;
        }

        /* Table Header and Row Styling */
        .table thead tr {
            background: linear-gradient(to right, rgba(var(--teacher-green-rgb), 0.08), rgba(var(--teacher-green-rgb), 0.16));
            transition: 0.3s;
        }



        .table th,
        .table td {
            border: none;
            color: var(--teacher-green-dark);
        }

        .table td {
            color: #424242;
        }

        .table th {
            color: var(--teacher-green-dark);
        }

    
        .alert-success {
            background-color: rgba(var(--teacher-green-rgb), 0.1);
            border-color: rgba(var(--teacher-green-rgb), 0.22);
            color: var(--teacher-green);
        }


        /* Responsive Table */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    
        <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color: #ffffff">
                       سجلات الحضور
                    </h4>
                   <a href="{{ route('teacher.attendances.create') }}" class="btn btn-light btn-sm">
           <i class="fas fa-plus-circle mr-1"></i> إضافة حضور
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
                        <th style="width:140px">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $labels = [
                            'present' => 'حاضر',
                            'absent'  => 'غائب',
                            'late'    => 'متأخر',
                            'excused' => 'بعذر'
                        ];
                        $badges = [
                            'present' => 'success',
                            'absent'  => 'danger',
                            'late'    => 'warning',
                            'excused' => 'secondary'
                        ];
                    @endphp

                    @foreach ($attendances as $a)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($a->date)->format('Y-m-d') }}</td>
                            <td>{{ optional($a->group->center)->name }}</td>
                            <td>{{ optional($a->group)->name }}</td>
                            <td>{{ optional($a->student)->name }}</td>
                            <td>
                                <span class="badge bg-{{ $badges[$a->status] ?? 'light' }}">
                                    {{ $labels[$a->status] ?? $a->status }}
                                </span>
                            </td>
                            <td class="text-break" style="max-width: 380px;">
                                {{ $a->notes }}
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('teacher.attendances.edit', $a) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        تعديل
                                    </a>

                                    <form action="{{ route('teacher.attendances.destroy', $a) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا السجل؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            حذف
                                        </button>
                                    </form>
                                </div>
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

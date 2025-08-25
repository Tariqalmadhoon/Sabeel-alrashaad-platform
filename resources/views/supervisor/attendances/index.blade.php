@extends('supervisor.master')

@section('content')

@section('title', 'سجلات الحضور')


<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="mb-0">سجلات الحضور</h3>
        <a href="{{ route('supervisor.attendances.create') }}" class="btn btn-primary">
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

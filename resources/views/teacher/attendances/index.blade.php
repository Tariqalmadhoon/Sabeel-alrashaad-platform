@extends('teacher.master')

@section('title', 'سجلات الحضور (المعلّم)')

@section('content')
<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="mb-0">سجلات الحضور</h3>
        <a href="{{ route('teacher.attendances.create') }}" class="btn btn-primary" style="background-color: #16A34A;">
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

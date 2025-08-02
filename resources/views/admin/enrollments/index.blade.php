@extends('admin.master')
@section('title', 'قائمة التسجيلات')

@section('content')
<h2>قائمة التسجيلات</h2>
<a href="{{ route('admin.enrollments.create') }}" class="btn btn-success mb-3">تسجيل طالب جديد</a>
<table class="table" id="datatable">
    <thead>
        <tr>
            <th>الطالب</th>
            <th>المجموعة</th>
            <th>تاريخ التسجيل</th>
            <th>الحالة</th>
            <th>الخيارات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($enrollments as $enrollment)
        <tr>
            <td>{{ $enrollment->student->name }}</td>
            <td>{{ $enrollment->group->name }}</td>
            <td>{{ $enrollment->enrollment_date }}</td>
            <td>{{ $enrollment->status }}</td>
            <td>
                <a href="{{ route('admin.enrollments.edit', $enrollment->id) }}" class="btn btn-sm btn-primary">تعديل</a>
                <form action="{{ route('admin.enrollments.destroy', $enrollment->id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('هل أنت متأكد؟')" class="btn btn-sm btn-danger">حذف</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

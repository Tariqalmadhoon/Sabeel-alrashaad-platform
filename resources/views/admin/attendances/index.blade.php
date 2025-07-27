@extends('admin.master')

@section('title', 'سجل الحضور')

@section('content')
<div class="container">
    <h2>سجل الحضور</h2>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
        {{ session('success') }}
<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  <span aria-hidden="true">&times;</span>
</button>
    </div>
@endif

    <a href="{{ route('admin.attendances.create') }}" class="btn btn-primary mb-3">تسجيل حضور جديد</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>المجموعة</th>
                <th>التاريخ</th>
                <th>الحالة</th>
                <th>ملاحظات</th>
                <th>الخيارات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->student->name ?? '-' }}</td>
                    <td>{{ $attendance->group->name ?? '-' }}</td>
                    <td>{{ $attendance->date }}</td>
                    <td>
                        @switch($attendance->status)
                            @case('present') <span style="color: white" class="badge bg-success">حاضر</span> @break
                            @case('absent') <span style="color: white" class="badge bg-danger">غائب</span> @break
                            @case('excused') <span style="color: white" class="badge bg-warning">معتذر</span> @break
                        @endswitch
                    </td>
                    <td>{{ $attendance->notes }}</td>
                    <td>
                        <a href="{{ route('admin.attendances.edit', $attendance->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                        <form action="{{ route('admin.attendances.destroy', $attendance->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('هل أنت متأكد من الحذف؟');" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">لا توجد بيانات حضور مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@extends('supervisor.master')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>حصص أونلاين</h4>

    </div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>

                <th>المعلم</th>
                <th>عنوان الحصة</th>
                <th>تاريخ البداية</th>
                <th>المدة</th>
                {{-- <th>رابط الحصة</th>
                <th>العمليات</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($sessions as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->teacher->name }}</td>
                    <td>{{ $s->title }}</td>
                    <td>{{ $s->start_time->format('Y-m-d H:i') }}</td>
                    <td>{{ $s->duration }}</td>

                </tr>

            @endforeach
        </tbody>

    </table>
@endsection

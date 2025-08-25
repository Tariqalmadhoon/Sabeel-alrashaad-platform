@extends('admin.master')
@section('title', 'قائمة المعلمين')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <h2 style="color: red">قائمة المعلمين</h2>
    <br>
    
    <table class="table" id="datatable" >
        <thead>
            <tr>
                <th>اسم المعلم</th>
                <th>البريد الالكتروني</th>
                <th>رقم الهاتف</th>
                <th>تاريخ الميلاد</th>
                <th>العنوان</th>
                <th>تاريخ التسجيل</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td><i class="bi bi-envelope-at"></i>{{ $teacher->email }}</td>
                    @if ($teacher->phone == null)
                        <td>لا يوجد رقم هاتف</td>
                    @else
                        <td><i class="bi bi-telephone-fill"></i> {{ $teacher->phone }}</td>
                    @endif
                    @if ($teacher->birth_date == null)
                        <td>لا يوجد تاريخ ميلاد</span></td>
                    @else

                        <td><i class="bi bi-calendar3"></i>{{ $teacher->birth_date }}</span></td>
                    @endif
                    @if ($teacher->address == null)
                        <td>لا يوجد عنوان</td>
                    @else

                        <td><i class="bi bi-geo-alt-fill"></i>{{ $teacher->address }}</td>
                    @endif
                    <td class="text-success">{{ $teacher->created_at }}</td>

                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

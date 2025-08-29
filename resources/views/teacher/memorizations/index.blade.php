@extends('teacher.master')

@section('title', 'سجل تسميع الطلاب حسب مجموعاتك')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">سجل تسميع الطلاب في مجموعاتك</h2>

    <div class="card">
        <div class="card-header text-center">قائمة سجلات التسميع</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover text-center" id="datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>اسم الطالب</th>
                        <th>المجموعة</th>
                        <th>السورة</th>
                        <th>من الآية</th>
                        <th>إلى الآية</th>
                        <th>الحالة</th>
                        <th>التقييم</th>
                        <th>الملاحظات</th>
                        <th>التاريخ</th>
                        <th>اليوم</th>
                        <th>تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($memorizations as $record)
                        <tr>
                            <td>{{ $record->id }}</td>
                            <td>{{ $record->student->name }}</td>
                            <td>
                                @foreach ($record->student->groupsAsStudent as $group)
                                    {{ $group->name }}<br>
                                @endforeach
                            </td>
                            <td>{{ $record->surah }}</td>
                            <td>{{ $record->from_verse }}</td>
                            <td>{{ $record->to_verse }}</td>
                            <td>{{ $record->status == 'new' ? 'جديد' : 'محفوظ' }}</td>
                            <td>{{ $record->evaluation_label }}</td>
                            <td>{{ $record->notes }}</td>
                            <td>{{ \Carbon\Carbon::parse($record->date)->format('Y-m-d') }}</td>
                            <td>{{ \Carbon\Carbon::parse($record->date)->translatedFormat('l') }}</td>
                            <td>{{ $record->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">لا توجد سجلات متاحة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

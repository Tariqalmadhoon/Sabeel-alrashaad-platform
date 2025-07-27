@extends('supervisor.master')
@section('title', 'قائمة التسجيلات')

@section('content')

<!-- animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .card-container {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        padding: 30px;
        animation: fadeIn 0.5s ease-in-out;
    }

    .search-input {
        max-width: 300px;
        border-radius: 8px;
    }

    .table thead {
        background-color: #f8f9fa;
        color: #495057;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    .btn-primary, .btn-danger, .btn-success {
        border-radius: 6px;
        padding: 6px 14px;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #004080;
    }

    .btn-danger:hover {
        background-color: #8b0000;
    }

    .btn-success:hover {
        background-color: #1a7f3c;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

<div class="container card-container animate__animated animate__fadeIn">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-muted">قائمة التسجيلات</h4>
        <a href="{{ route('supervisor.enrollments.create') }}" class="btn btn-success">تسجيل طالب جديد</a>
    </div>

    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control search-input" placeholder="ابحث عن اسم الطالب...">
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center" id="enrollmentTable">
            <thead>
                <tr>
                    <th>اسم الطالب</th>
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
                        <a href="{{ route('supervisor.enrollments.edit', $enrollment->id) }}" class="btn btn-sm btn-primary">تعديل</a>
                        <form action="{{ route('supervisor.enrollments.destroy', $enrollment->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('هل أنت متأكد من حذف هذا التسجيل؟')" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- JS للبحث -->
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#enrollmentTable tbody tr');

        rows.forEach(row => {
            const studentName = row.cells[0].textContent.toLowerCase();
            const groupName   = row.cells[1].textContent.toLowerCase();

            const matches = studentName.includes(query) || groupName.includes(query);
            row.style.display = matches ? '' : 'none';
        });
    });
</script>


@endsection

@extends('supervisor.master')
@section('title', 'قائمة التسجيلات')

@section('content')

    <!-- animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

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


    @if($errors->any())
        <div class="alert alert-danger animate__animated animate__shakeX">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<h4 class="page-title">قائمة التسجيلات</h4>

    <div class="container card-container animate__animated animate__fadeIn">
       <div class="card-header py-3 d-flex justify-content-end align-items-center">
            <a href="{{ route('supervisor.enrollments.create') }}" class="btn btn-success mb-3">تسجيل طالب جديد</a>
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
                    @foreach ($enrollments as $enrollment)
                        <tr>
                            <td>{{  $enrollment->student?->name ?? '—' }}</td>
                            <td>{{ $enrollment->group->name ?? '—' }}</td>
                            <td>{{ $enrollment->enrollment_date }}</td>
                            <td>{{ $enrollment->status }}</td>
                            <td>
                                <a href="{{ route('supervisor.enrollments.edit', $enrollment->id) }}"
                                    class="btn btn-sm btn-primary">تعديل</a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                    data-target="#delete{{ $enrollment->id }}" title="حذف">حذف</button>

                            </td>
                        </tr>
                        <!-- delete_modal_enrollment -->
                        <div class="modal fade" id="delete{{ $enrollment->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                            style="position: absolute; left: 10px;">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <h6 class="modal-title">حذف التسجيل</h6>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('supervisor.enrollments.destroy', $enrollment->id) }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-body">
                                                <p>هل انت متاكد من عملية الحذف ؟</p><br>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">الغاء</button>
                                                <button type="submit" class="btn btn-danger">تاكيد</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- JS للبحث -->
    <script>
        document.getElementById('searchInput').addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#enrollmentTable tbody tr');

            rows.forEach(row => {
                const studentName = row.cells[0].textContent.toLowerCase();
                const groupName = row.cells[1].textContent.toLowerCase();

                const matches = studentName.includes(query) || groupName.includes(query);
                row.style.display = matches ? '' : 'none';
            });
        });
    </script>


@endsection

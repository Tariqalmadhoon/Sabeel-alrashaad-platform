@extends('teacher.master')

@section('title', 'قائمة الطلاب')


@section('css')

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

        /* Success Message Styling */
        .alert-success {
            background-color: rgba(var(--teacher-green-rgb), 0.1);
            border-color: rgba(var(--teacher-green-rgb), 0.22);
            color: var(--teacher-green);
        }


        /* Responsive Table */
        .table-responsive {
            overflow-x: auto;
        }

        /* Search Input Style */
        #searchInput {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
            background-color: #ffffff;
        }
    </style>

@section('content')

    <body>

        <div class="container py-4">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color: #ffffff">
                        <i class="fas fa-users mr-2"></i> قائمة الطلاب
                    </h4>
                    <a href="{{ route('teacher.students.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus-circle mr-1"></i> إضافة طالب جديد
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- بحث في الجدول -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن طالب..."
                            style="width: 25%;">
                    </div>



                    <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">
                        <div class="d-flex justify-content-start gap-2 mb-3">
                            <a href="{{ route('teacher.students.export.excel') }}" class="btn btn-success">
                                تصدير Excel
                            </a>
                            <a href="{{ route('teacher.students.export.pdf') }}" class="btn btn-danger">
                                تصدير PDF
                            </a>
                        </div>

                        <table class="table table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>اسم الطالب</th>
                                    <th>رقم الهاتف</th>
                                    <th>تاريخ الميلاد</th>
                                    <th>الجنس</th>
                                    <th>العنوان</th>
                                    <th width="15%">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td dir="ltr">{{ $student->phone }}</td>
                                        <td>{{ date('Y/m/d', strtotime($student->birth_date)) }}</td>
                                        <td>
                                            @if ($student->gender == 'ذكر')
                                                <span class="badge"
                                                    style="background-color: rgba(var(--teacher-green-rgb), 0.25);">{{ $student->gender }}</span>
                                            @else
                                                <span class="badge"
                                                    style="background-color: rgba(var(--teacher-green-rgb), 0.4);">{{ $student->gender }}</span>
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($student->address, 20) }}</td>
                                        <td>


                                            <a href="{{ route('teacher.students.profile', $student->id) }}"
                                                class="btn btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('teacher.students.edit', $student->id) }}" class="btn btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-user-graduate fa-3x mb-3"></i><br>
                                            لا يوجد طلاب في هذه المجموعة.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($students instanceof \Illuminate\Pagination\LengthAwarePaginator && $students->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $students->links('vendor.pagination.custom-green') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- JavaScript للبحث داخل الجدول -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById("searchInput");

                searchInput.addEventListener("keyup", function() {
                    let filter = searchInput.value.toLowerCase();
                    let rows = document.querySelectorAll("#datatable tbody tr");

                    rows.forEach(function(row) {
                        let cells = row.getElementsByTagName("td");
                        let found = false;

                        for (let i = 0; i < cells.length; i++) {
                            if (cells[i].textContent.toLowerCase().includes(filter)) {
                                found = true;
                                break;
                            }
                        }

                        if (found) {
                            row.style.display = "";
                        } else {
                            row.style.display = "none";
                        }
                    });
                });
            });
        </script>

        <!-- إضافة رابط ملف CSS -->
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    </body>
@endsection

@extends('teacher.master')

@section('content')
<style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5fef5;
        }

        /* Table Hover Effect */
        .table-hover tbody tr:hover {
            background-color: #f1f8e9 !important;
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
            box-shadow: 0 4px 12px rgba(34, 180, 41, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Header Style for Card */
        .card-header {
            background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
            color: white;
            border-bottom: none;

        }

        /* Button Hover Effect */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
            transition: 0.3s;
        }

        /* Table Header and Row Styling */
        .table thead tr {
            background: linear-gradient(to right, #e8f5e9, #c8e6c9);
            transition: 0.3s;
        }



        .table th,
        .table td {
            border: none;
            color: #1b5e20;
        }

        .table td {
            color: #424242;
        }

        .table th {
            color: #1b5e20;
        }

        /* Success Message Styling */
        .alert-success {
            background-color: #e8f5e9;
            border-color: #c8e6c9;
            color: #2e7d32;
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
<div class="container py-4">
            <div class="card shadow-sm">
   <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0" style="color: #ffffff">حصص أونلاين</h4>
        <a href="{{ route('teacher.remote-sessions.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus-circle mr-1"></i>إضافة حصة جديدة</a>

    </div>
    <div class="card-body">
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
                <th>رابط الحصة</th>
                <th>العمليات</th>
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
                    <td>

                            <a target="_blank" href="{{ $s->start_url }}" class="btn btn-outline-primary btn-sm">ابدأ الآن</a>
                    </td>
                    <td>
                        <a href="{{ route('teacher.remote-sessions.edit', $s->id) }}"
                                class="btn btn-sm btn-success">تعديل</a>

                         <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                data-target="#delete{{ $s->id }}" title="حذف">حذف</button>

                           
                    </td>
                </tr>
                <!-- delete_modal_session -->
                <div class="modal fade" id="delete{{ $s->id }}" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                    style="position: absolute; left: 10px;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <h6 class="modal-title">حذف الحصة</h6>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('teacher.remote-sessions.destroy', $s->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-body">
                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                        <input class="form-control" type="text" value="{{ $s->title }}"
                                            readonly>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button type="submit" class="btn btn-danger">تاكيد</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </tbody>
        {{ $sessions->links() }}

    </table>
@endsection

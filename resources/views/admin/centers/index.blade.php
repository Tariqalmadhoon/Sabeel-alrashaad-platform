@extends('admin.master')

@section('title', 'Centers List')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        /* تأثير hover ناعم وخفيف باللون الأخضر */
        table tbody tr:hover {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            transition: background 0.3s ease-in-out;
        }

        .table th {
            background-color: #16A34A !important;
            color: white;
            border-radius: 5px
        }

        .badge-time {
            font-size: 0.85rem;
            padding: 0.4em 0.6em;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }
        .btn-success{
            background-color: #16A34A;
        }
        /*override*/
        @media (max-width: 768px) {
            .sidebar .nav-item .collapse {
                right: 111px;
            }
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <div class="container-fluid">

        <h1 class="h3 mb-4 text-center fw-bold">قائمة المراكز</h1>

        <div class="card border-success shadow">

            <div style="margin:10px" class="card-body p-0">
                <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">

                <a href="{{ route('admin.centers.export.excel') }}" class="btn btn-sm btn-success ml-2">
                    <i class="bi bi-file-earmark-excel"></i> تصدير Excel
                </a>
                <a href="{{ route('admin.centers.export.pdf') }}" class="btn btn-sm btn-danger">
                    <i class="bi bi-filetype-pdf"></i> تصدير PDF
                </a>
                </div>
                <div class="table-responsive">
                    <table id="datatable" class="table table-bordered table-striped table-hover m-0 text-center">
                        <thead>
                            <tr>
                                <th>الرقم</th>
                                <th>الاسم</th>
                                <th>المشرف</th>
                                <th>الموقع</th>
                                <th>الوصف</th>
                                <th>رقم التواصل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الافتتاح</th>
                                <th>الإغلاق</th>
                                <th>أنشئ في</th>
                                <th>آخر تحديث</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($centers as $center)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-success fw-bold">{{ $center->name }}</td>
                                    <td class="text-success fw-bold">
                                        @if ($center->supervisor)
                                            {{ $center->supervisor->name }}
                                        @else
                                            لا يوجد مشرف
                                        @endif
                                    </td>
                                    <td>{{ $center->location }}</td>
                                    <td>{{ Str::limit($center->description, 40) }}</td>
                                    <td><i class="bi bi-telephone-fill"></i> {{ $center->contact_phone }}</td>
                                    <td><i class="bi bi-envelope-at"></i> {{ $center->contact_email }}</td>
                                    <td><span class="badge bg-success badge-time"
                                            style="color:white;">{{ $center->opening_time }}</span></td>
                                    <td><span class="badge bg-danger badge-time"
                                            style="color:white;">{{ $center->closing_time }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($center->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($center->updated_at)->diffForHumans() }}</td>
                                    <td>
                                        

                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#delete{{ $center->id }}" title="حذف"><i
                                                class="bi bi-trash"></i></button>
                                             <a href="{{ route('admin.centers.edit', $center->id) }}"
                                            class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                    </td>
                                </tr>
                                <!-- delete_modal_Center -->
                                <div class="modal fade" id="delete{{ $center->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف المركز</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('admin.centers.destroy', $center->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-body">
                                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                        <input class="form-control" type="text"
                                                            value="{{ $center->name }}" readonly>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

@endsection

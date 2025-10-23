@extends('admin.master')

@section('title', 'Groups List')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        table tbody tr:hover {
            background: linear-gradient(to right, #d1ecf1, #bee5eb);
            transition: background 0.3s ease-in-out;
        }

        .table th {
            background-color: #169e51 !important;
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
        <h1 class="h3 mb-4 text text-center fw-bold">قائمة المجموعات</h1>

        <div class="card border shadow">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">
                    <a href="{{ route('admin.groups.export.pdf') }}" class="btn btn-sm btn-danger ml-2">
                        <i class="bi bi-filetype-pdf"></i> تصدير PDF
                    </a>
                    <a href="{{ route('admin.groups.export.excel') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-excel"></i> تصدير Excel
                    </a>
                </div>
                <div class="table-responsive">
                    <table id="datatable" class="table table-bordered table-striped table-hover m-0 text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المجموعة</th>
                                <th>المركز</th>
                                <th>مشرف المركز  </th>

                                <th>المعلم</th>
                                <th>المستوى</th>
                                <th>وقت البدء</th>
                                <th>وقت الانتهاء</th>
                                <th>الأيام</th>
                                <th>أنشئت في</th>
                                <th>آخر تعديل</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($groups as $group)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold text-green">{{ $group->name }}</td>
                                    <td>{{ $group->center->name }}</td>
                                    <td>{{$group->center->supervisor->name}}</td>
                                    <td>{{ $group->teacher->name }}</td>
                                    <td>{{ $group->level }}</td>
                                    <td><span class="badge bg-success text-white">{{ $group->start_time }}</span></td>
                                    <td><span class="badge bg-danger text-white">{{ $group->end_time }}</span></td>
                                    <td>{{ $group->days }}</td>
                                    <td>{{ \Carbon\Carbon::parse($group->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($group->updated_at)->diffForHumans() }}</td>

                                    <td class="text-nowrap">
                                        

                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#delete{{ $group->id }}"
                                                title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <a href="{{ route('admin.groups.edit', $group->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <!-- delete_modal_group -->
                                <div class="modal fade" id="delete{{ $group->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف المجموعة</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('admin.groups.destroy', $group->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-body">
                                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                        <input class="form-control" type="text"
                                                            value="{{ $group->name }}" readonly>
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


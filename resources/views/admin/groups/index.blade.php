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
            color: #fff;
            border-radius: 5px;
        }
        .badge-time {
            font-size: 0.85rem;
            padding: 0.4em 0.6em;
        }
        .table td, .table th { vertical-align: middle !important; }
        @media (max-width: 768px) {
            .sidebar .nav-item .collapse { right: 111px; }
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                                <th>مشرف المركز</th>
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

                                    {{-- null-safe + fallback texts --}}
                                    <td>{{ $group->center?->name ?? 'بدون مركز' }}</td>
                                    <td>{{ $group->center?->supervisor?->name ?? 'بدون مشرف' }}</td>
                                    <td>{{ $group->teacher?->name ?? 'بدون معلم' }}</td>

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

                                <!-- Delete Modal (Bootstrap 5) -->
                                <div class="modal fade" id="delete{{ $group->id }}" tabindex="-1"
                                     aria-labelledby="deleteLabel{{ $group->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="deleteLabel{{ $group->id }}">حذف المجموعة</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>

                                            <form action="{{ route('admin.groups.destroy', $group->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-body">
                                                    <p>هل انت متأكد من عملية الحذف؟</p>
                                                    <input class="form-control" type="text" value="{{ $group->name }}" readonly>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                    <button type="submit" class="btn btn-danger">تأكيد</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Delete Modal -->
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap 5 bundle (مطلوب للمودالات) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
@endsection
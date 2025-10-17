@extends('admin.master')

@section('title', 'قائمة التسميع')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        table tbody tr:hover {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            transition: background 0.3s ease-in-out;
        }

        .table th {
            background-color: #12a632 !important;
            color: white;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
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
    @if (session('danger'))
        <div class="alert alert-danger alert-dismissible fade show text-center mt-3" role="alert">
            {{ session('danger') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="container-fluid">
        <h1 class="h3 mb-4  text-center fw-bold">قائمة التسميع</h1>


        <div class="card border-success shadow">
            <div class="card-body">
                   <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">

                <a href="{{ route('admin.memorizations.export.excel') }}" class="btn btn-sm btn-success ml-2">
                    <i class="bi bi-file-earmark-excel"></i> تصدير Excel
                </a>
                <a href="{{ route('admin.memorizations.export.pdf') }}" class="btn btn-sm btn-danger">
                    <i class="bi bi-filetype-pdf"></i> تصدير PDF
                </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover m-0 text-center" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الطالب</th>
                                <th>المعلم</th>
                                <th>السورة</th>
                                <th>من آية</th>
                                <th>إلى آية</th>
                                <th>الحالة</th>
                                <th>التقييم</th>
                                <th>الملاحظات</th>
                                <th>التاريخ</th>
                                <th>أنشئ في</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($memorizations as $memorization)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $memorization->student->name ?? '—' }}</td>
                                    <td>{{ $memorization->teacher->name ?? '—' }}</td>
                                    <td>{{ $memorization->surah }}</td>
                                    <td>{{ $memorization->from_verse }}</td>
                                    <td>{{ $memorization->to_verse }}</td>
                                    <td>{{ $memorization->status }}</td>
                                    <td>{{ $memorization->evaluation }}</td>
                                    <td>{{ Str::limit($memorization->notes, 30) }}</td>
                                    <td>{{ $memorization->date }}</td>
                                    <td>{{ \Carbon\Carbon::parse($memorization->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>
                                        
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#delete{{ $memorization->id }}" title="حذف"><i
                                                class="bi bi-trash"></i></button>
                                                <a href="{{ route('admin.memorizations.edit', $memorization->id) }}"
                                            class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>

                                    </td>
                                </tr>
                                <!-- delete_modal_memorization -->
                                <div class="modal fade" id="delete{{ $memorization->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف التسميع</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form
                                                    action="{{ route('admin.memorizations.destroy', $memorization->id) }}"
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
                            @empty
                                <tr>
                                    <td colspan="12">لا توجد تسميعات حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

@endsection

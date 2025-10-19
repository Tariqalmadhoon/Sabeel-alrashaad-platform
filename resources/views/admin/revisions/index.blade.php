@extends('admin.master')

@section('title', 'قائمة المراجعة')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    table tbody tr:hover {
        background: linear-gradient(to right, #d4edda, #c3e6cb);
        transition: background 0.3s ease-in-out;
    }

    .table th {
        background-color: #16A34A !important;
        color: white;
    }

    .table td, .table th {
        vertical-align: middle !important;
    }
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4  text-center fw-bold">قائمة المراجعة</h1>

    <div class="container">
        <p>قسم ديوان الحفاظ هو قسم مختص في متابعة الطلاب الذين اتموا حفظ القران كاملا <span style="color: red;">(متوقف حاليا )</span></p>
    </div>
    <div class="card border-success shadow">
        <div class="card-body">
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
                        @forelse($revisions as $revision)
                        <tr>
                            <td>{{ $revision->id }}</td>
                            <td>{{ $revision->student->name ?? '—' }}</td>
                            <td>{{ $revision->teacher->name ?? '—' }}</td>
                            <td>{{ $revision->surah }}</td>
                            <td>{{ $revision->from_verse }}</td>
                            <td>{{ $revision->to_verse }}</td>
                            <td>{{ $revision->status }}</td>
                            <td>{{ $revision->revision }}</td>
                            <td>{{ Str::limit($revision->notes, 30) }}</td>
                            <td>{{ $revision->date }}</td>
                            <td>{{ \Carbon\Carbon::parse($revision->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                
                                 <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#delete{{ $revision->id }}" title="حذف"><i
                                                class="bi bi-trash"></i></button>
                                 <a href="{{ route('admin.revisions.edit', $revision->id) }}" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.revisions.destroy', $revision->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                          <!-- delete_modal_revision -->
                                <div class="modal fade" id="delete{{ $revision->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف المراجعة</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form
                                                    action="{{ route('admin.revisions.destroy', $revision->id) }}"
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

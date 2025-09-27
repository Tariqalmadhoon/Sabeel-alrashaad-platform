@extends('teacher.master')
@section('title', ' الطلاب المتميزون')
@section('content')
    <div class="container py-4">
        <h3 class="mb-4">الطلاب المتميزون</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('teacher.featured-nominations.create') }}" class="btn btn-success mb-3" style="background-color: #16A34A;">
            اضافة طالب متميز
        </a>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr class="text-nowrap">
                        <th class="text-center">الطالب</th>
                        <th class="text-center">المجموعة</th>
                        <th class="text-center">المركز</th>
                        <th class="text-center">الشهر/السنة</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الاجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $it)
                        <tr>
                            <td class="text-center">{{ optional($it->student)->name ?? '—' }}</td>
                            <td class="text-center">{{ optional($it->group)->name ?? '—' }}</td>
                            <td class="text-center">{{ optional($it->center)->name ?? '—' }}</td>
                            <td class="text-center">{{ $it->month }}/{{ $it->year }}</td>
                            <td class="text-center">
                                @if($it->status == 'pending')
                                    <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                @elseif($it->status == 'published')
                                    <span class="badge bg-primary">منشور</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('teacher.featured-nominations.edit', $it->id) }}"
                                    class="btn btn-sm btn-success">تعديل</a>

                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                    data-target="#delete{{ $it->id }}" title="حذف">حذف</button>



                            </td>
                        </tr>
                         <!-- delete_modal -->
                        <div class="modal fade" id="delete{{ $it->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                            style="position: absolute; left: 10px;">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        <h6 class="modal-title">حذف الطالب المتميز</h6>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('teacher.featured-nominations.destroy', $it->id) }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-body">
                                                <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                <input class="form-control" type="text" value="{{ $it->student->name }}"
                                                    readonly>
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
                            <td colspan="4" class="text-center text-muted">لا توجد بيانات بعد.</td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection

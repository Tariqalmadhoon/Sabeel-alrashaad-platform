@extends('admin.master')
@section('title', 'قائمة التسجيلات')

@section('content')

    <h2 class="h3 mb-4 text-center fw-bold">قائمة التسجيلات</h2>
      <div class="card border shadow">
       <div class="card-header py-3 d-flex justify-content-end align-items-center">
        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-success mb-3">
            تسجيل طالب جديد
        </a>
        </div>
    

    <table class="table" id="datatable">
        <thead>
            <tr>
                <th>الطالب</th>
                <th>المجموعة</th>
                <th>تاريخ التسجيل</th>
                <th>الحالة</th>
                <th>الخيارات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->student->name }}</td>
                    <td>{{ $enrollment->group->name }}</td>
                    <td>{{ $enrollment->enrollment_date }}</td>

                    @if ($enrollment->status == 'active')
                        <td><span class="badge badge-pill badge-success">{{ $enrollment->status }}</span>
                        </td>
                    @else
                        <td><span class="badge badge-pill badge-danger">{{ $enrollment->status }}</span>
                        </td>
                    @endif
                        <td>
                            <a href="{{ route('admin.enrollments.edit', $enrollment->id) }}"
                                class="btn btn-sm btn-outline-success">تعديل</a>

                            <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                data-target="#delete{{ $enrollment->id }}" title="حذف">حذف</button>


                        </td>
                </tr>
            </div>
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
                                <form action="{{ route('admin.enrollments.destroy', $enrollment->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-body">
                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                        <input class="form-control" type="text" value="{{ $enrollment->student->name }}"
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
        </tbody>
    </table>
@endsection

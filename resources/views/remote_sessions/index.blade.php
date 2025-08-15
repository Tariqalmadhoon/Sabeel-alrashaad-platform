@extends('teacher.master')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>حصص أونلاين</h4>
        <a href="{{ route('teacher.remote-sessions.create') }}" class="btn btn-success">إضافة حصة جديدة</a>

    </div>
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

                            {{-- <form method="POST" action="{{ route('teacher.remote-sessions.destroy', $s->id) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">حذف</button>
                            </form> --}}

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
        </tbody>
        {{ $sessions->links() }}

    </table>
@endsection

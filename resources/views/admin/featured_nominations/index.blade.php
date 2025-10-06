@extends('admin.master')
@section('title', ' الطلاب المتميزون')
@section('content')
   <div class="container">
    <h1 class="h3 mb-4 text-center fw-bold">إدارة الطلاب المتميزين</h1>



    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>

                        <th>الطالب</th>
                        <th>المجموعة</th>
                        <th>المركز</th>
                        <th>الشهر/السنة</th>
                        <th>الحالة</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $it)
                        <tr>
                            <td>{{ $it->student->name ?? '—' }}</td>
                            <td>{{ $it->group->name ?? '—' }}</td>
                            <td>{{ $it->center->name ?? '—' }}</td>
                            <td>{{ $it->month }}/{{ $it->year }}</td>
                            <td>
                                <span class="badge
                                    @if($it->status=='pending')
                                     bg-warning text-white
                                    @else
                                    bg-success text-white
                                    @endif">
                                    {{ $it->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($it->status=='pending')
                                    <form action="{{ route('admin.featured_nominations.publish',$it) }}" method="POST" class="d-inline">@csrf
                                        <button class="btn btn-sm btn-outline-success" title="نشر">
                                            <i class="bi bi-broadcast"></i>
                                        </button>
                                    </form>

                                @endif



                                    <button class="btn btn-sm btn-outline-danger" data-toggle="modal" title="حذف" data-target="#delete{{ $it->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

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
                                        <form action="{{ route('admin.featured_nominations.destroy', $it->id) }}"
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
                        <tr><td colspan="6" class="text-center text-muted">لا توجد سجلات.</td></tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection

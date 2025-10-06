@extends('admin.master')

@section('title', 'قائمة المستخدمين')

@section('content')
   <style>
  html,body{
    margin:0; padding:0;
    direction: rtl; unicode-bidi: embed; text-align: right;
    font-family: 'amiri', sans-serif; font-size: 13px; color:#111;
  }

  .title{ font-size:18px; font-weight:700; text-align:center; margin:0 0 8px; }

  table{ width:100%; border-collapse: collapse; table-layout: fixed; }
  th, td{ padding:8px 10px; border:1px solid #d9e7da; line-height:1.6; }

  /* رأس الجدول – أخضر فاتح وحدود خضراء ناعمة */
  thead th{
    background:#16A34A;         /* لون الخلفية */
    color:#fafafa;               /* نص أخضر غامق بسيط */
    border-color:#c8e6c9;        /* نفس تون الخلفية */
    font-weight:600;
  }

  /* صفوف الجسم */
  tbody td{ background:#fff; }
  tbody tr:nth-child(odd) td{ background:#fafafa; }  /* زيبرا خفيفة */

  /* شارات الحالة */
  .badge{ display:inline-block; min-width:48px; padding:2px 8px; border-radius:4px; text-align:center; font-weight:600; font-size:12px; }
  .bg-success{ background:#4CAF50; color:#fff; border:1px solid #16A34A; } /* أخضر */
  .bg-danger{  background:#E53935; color:#fff; border:1px solid #D32F2F; } /* أحمر */
   .btn-success{
            background-color: #16A34A;
        }
  /* أعمدة تحتاج LTR */
  .ltr{ direction:ltr; unicode-bidi: embed; text-align:left; }
</style>
    <div class="container-fluid mt-4">
        <h1 class="h3 mb-4 text text-center fw-bold">قائمة المستخدمين</h1>
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-end align-items-center">
                <a href="{{ route('admin.users.create') }}" class="btn btn-success mb-3">
                    <i class="fas fa-plus-circle "></i> إضافة مستخدم جديد
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card-body">
                <div class="table-responsive">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="بحث بالاسم أو البريد...">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover" id="usersTable" width="100%" cellspacing="0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الدور</th>
                                <th>الجنس</th>
                                <th>الهاتف</th>
                                <th>تاريخ الميلاد</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                       <span class="badge
                                            {{ $user->role == 'admin' ? 'badge-primary' :
                                            ($user->role == 'supervisor' ? 'badge-info' :
                                            ($user->role == 'teacher' ? 'badge-warning' : 'badge-secondary')) }}">

                                            {{ $user->role == 'admin' ? 'مشرف عام' :
                                            ($user->role == 'supervisor' ? 'مشرف مركز' :
                                            ($user->role == 'teacher' ? 'معلم' : 'طالب')) }}
                                        </span>

                                    </td>
                                    <td>{{ $user->gender ? ($user->gender == 'male' ? 'ذكر' : 'أنثى') : '-' }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>{{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-sm btn-primary" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#delete{{ $user->id }}" title="حذف"><i
                                                    class="fas fa-trash-alt"></i></button>

                                        </div>
                                    </td>
                                </tr>
                                  <!-- delete_modal_User -->
                                <div class="modal fade" id="delete{{ $user->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف المستخدم</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-body">
                                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                        <input class="form-control"
                                                            type="text" value="{{ $user->name }}" readonly>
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
                                    <td colspan="7" class="text-center">لا توجد بيانات</td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- الترقيم المحسن -->
                @if ($users->hasPages())
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if ($users->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->previousPageUrl() }}"
                                                rel="prev">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                        @if ($page == $users->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($users->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->nextPageUrl() }}"
                                                rel="next">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // البحث الفوري
            const searchInput = document.getElementById('searchInput');

            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const tableRows = document.querySelectorAll('#usersTable tbody tr');

                tableRows.forEach(row => {
                    const name = row.cells[0].textContent.toLowerCase();
                    const email = row.cells[1].textContent.toLowerCase();

                    if (name.includes(searchTerm) || email.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>

    <style>
        .badge {
            font-size: 0.85em;
            padding: 0.35em 0.65em;
        }

        .card {
            border-radius: 10px;
        }

        .table th {
            white-space: nowrap;
        }

        .btn-group .btn {
            margin-right: 5px;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }

        .pagination {
            margin-top: 20px;
        }

        .page-item.active .page-link {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .page-link {
            color: #4e73df;
        }
    </style>
@endsection

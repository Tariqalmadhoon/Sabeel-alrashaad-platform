@extends('supervisor.master')

@section('title', 'قائمة المعلمين')

@section('content')
 <style>
        :root {
            --primary-color: #059669;
            --primary-dark: #059669;
            --text-dark: #1a1a1a;
            --text-light: #ffffff;
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
            font-size: 1.05rem;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            background: white;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--primary-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .table-wrap {
            overflow: auto;
            border-radius: 12px;
        }

        .table {
            width: 100%;
            font-size: 1rem;
            min-width: 1100px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 18px 14px;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .table tbody td {
            padding: 16px 14px;
            vertical-align: middle;
            background: #fff;
            border-top: 1px solid #eaeaea;
            font-size: 1rem;
        }

        .table tbody tr:hover td {
            background: rgba(5, 150, 105, 0.05);
        }

        .badge-time {
            font-size: 0.9rem;
            padding: 0.5em 1em;
            font-weight: 600;
            border-radius: 30px;
        }

        .badge-start {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-end {
            background: #ffebee;
            color: #d32f2f;
        }

        .level-badge {
            background: #ede7f6;
            color: #5e35b1;
            padding: .4em .8em;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: none;
            font-size: 1.2rem;
            transition: all .2s ease;
        }

        .btn-edit {
            background: #bbdefb;
            color: #0d47a1;
        }

        .btn-delete {
            background: #ffcdd2;
            color: #b71c1c;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }

        .action-btns {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn-success{
            background-color: #059669;
            border-color: #059669;
        }

        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .table-toolbar input {
            font-size: 1rem;
            padding: .6em .8em;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-row-animation {
            animation: fadeIn .5s ease both;
        }
    </style>


    <div class="container-fluid mt-4">
          @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div>   @endif

  @if(!empty($centerMissing) && $centerMissing)
    <div class="alert alert-info mb-3">
       لا يوجد مركز مرتبط بحسابك حاليًا. تواصل مع الادارة. ليتم ريطك بمركز
    </div>
  @endif
  
        <h1 class="page-title">قائمة المعلمين</h1>

        <div class="card mx-lg-4 mx-2 animate__animated animate__fadeInUp">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-end align-items-center">
               
                <a href="{{ route('supervisor.users.create') }}" class="btn btn-success mb-3">
                    <i class="fas fa-plus-circle"></i> إضافة معلم جديد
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
                <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">
                    <a href="{{ route('supervisor.teachers.export.excel') }}" class="btn btn-success">
                        تصدير Excel
                    </a>



                    <a href="{{ route('supervisor.teachers.export.pdf') }}" class="btn btn-danger">
                        تصدير PDF
                    </a>


                </div>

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
                                <th>رقم الهوية </th>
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
                                        <span class="badge badge-primary">
                                            {{ $user->role == 'teacher' ? 'محفظ' : 'مستخدم' }}
                                        </span>
                                    </td>
                                    <td>{{ $user->gender ? ($user->gender == 'male' ? 'ذكر' : 'أنثى') : '-' }}</td>
                                    <td>{{ $user->identity_number }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>{{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('supervisor.users.edit', $user->id) }}"
                                                class="btn btn-sm btn-primary" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#delete{{ $user->id }}" title="حذف"><i
                                                    class="fas fa-trash-alt"></i></button>


                                            <form action="{{ route('supervisor.users.destroy', $user->id) }}"
                                                method="POST" class="d-inline mr-2">
                                                @csrf
                                                @method('DELETE')

                                            </form>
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
                                                <form action="{{ route('supervisor.users.destroy', $user->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-body">
                                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                        <input class="form-control" type="text"
                                                            value="{{ $user->name }}" readonly>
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

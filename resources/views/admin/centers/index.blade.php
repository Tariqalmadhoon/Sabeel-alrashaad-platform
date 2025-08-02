@extends('admin.master')

@section('title', 'Centers List')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* تأثير hover ناعم وخفيف باللون الأخضر */
        table tbody tr:hover {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            transition: background 0.3s ease-in-out;
        }

        .table th {
            background-color: #12a632 !important;
            color: white;
        }

        .badge-time {
            font-size: 0.85rem;
            padding: 0.4em 0.6em;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }

        /*override*/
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
        <h1 class="h3 mb-4 text-success text-center fw-bold">قائمة المراكز</h1>

        <div class="card border-success shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover m-0 text-center">
                        <thead>
                            <tr>
                                <th>الرقم</th>
                                <th>الاسم</th>
                                <th>المشرف</th>
                                <th>الموقع</th>
                                <th>الوصف</th>
                                <th>رقم التواصل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الافتتاح</th>
                                <th>الإغلاق</th>
                                <th>أنشئ في</th>
                                <th>آخر تحديث</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($centers as $center)
                                <tr>
                                    <td>{{ $center->id }}</td>
                                    <td class="text-success fw-bold">{{ $center->name }}</td>
                                    <td class="text-success fw-bold">
                                        @if ($center->user)
                                            {{ $center->user->name }}
                                        @else
                                            لا يوجد مشرف
                                        @endif
                                    </td>
                                    <td>{{ $center->location }}</td>
                                    <td>{{ Str::limit($center->description, 40) }}</td>
                                    <td><i class="bi bi-telephone-fill"></i> {{ $center->contact_phone }}</td>
                                    <td><i class="bi bi-envelope-at"></i> {{ $center->contact_email }}</td>
                                    <td>
                                        <span class="badge bg-success badge-time" style="color:white;">
                                            {{ $center->opening_time }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger badge-time" style="color:white;">
                                            {{ $center->closing_time }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($center->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($center->updated_at)->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.centers.edit', $center->id) }}" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.centers.destroy', $center->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
@endsection

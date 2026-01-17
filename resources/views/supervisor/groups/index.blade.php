@extends('supervisor.master')

@section('title', 'Groups List')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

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

    <div class="container-fluid py-4 animate__animated animate__fadeIn">
        <h1 class="page-title">قائمة المجموعات</h1>

        <div class="card mx-lg-4 mx-2 animate__animated animate__fadeInUp">
            <div class="card-body">

                       <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">
                    <a href="{{ route('supervisor.groups.export.excel') }}" class="btn btn-success">
                        تصدير Excel
                    </a>



                    <a href="{{ route('supervisor.groups.export.pdf') }}" class="btn btn-danger">
                        تصدير PDF
                    </a>


                </div>

                <div class="table-wrap">
                    <table class="table table-hover" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المجموعة</th>
                                <th>المركز</th>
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
                            @foreach ($groups as $index => $group)
                                <tr class="table-row-animation" style="animation-delay: {{ $index * 0.04 }}s">
                                    <td>{{ $group->id }}</td>
                                    <td class="fw-bold text-success" >
                                        <a  href="{{ route('supervisor.groups.show', $group) }}"
                                            class="text-decoration-none" style="color:#059669;">
                                            {{ $group->name }}
                                        </a>
                                    </td>
                                    <td>{{ $group->center->name }}</td>
                                    <td>{{ $group->teacher->name }}</td>
                                    <td><span class="level-badge">{{ $group->level }}</span></td>
                                    <td><span class="badge badge-time badge-start">{{ $group->start_time }}</span></td>
                                    <td><span class="badge badge-time badge-end">{{ $group->end_time }}</span></td>
                                    <td>{{ $group->days }}</td>
                                    <td>{{ \Carbon\Carbon::parse($group->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($group->updated_at)->diffForHumans() }}</td>
                                    <td>
                                        <div class="action-btns">
                                            
                                            <button type="button" class="btn-action btn-delete" data-bs-toggle="modal"
                                                data-bs-target="#delete{{ $group->id }}"><i
                                                    class="bi bi-trash"></i></button>
                                            <a href="{{ route('supervisor.groups.edit', $group->id) }}"
                                                class="btn-action btn-edit"><i class="bi bi-pencil"></i></a>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="delete{{ $group->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title">حذف المجموعة</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('supervisor.groups.destroy', $group->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <p>هل أنت متأكد من عملية الحذف؟</p>
                                                    <input class="form-control mb-3" type="text"
                                                        value="{{ $group->name }}" readonly>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">إلغاء</button>
                                                        <button type="submit" class="btn btn-danger">تأكيد</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('tableSearch');
            const rows = document.querySelectorAll('#datatable tbody tr');
            searchInput?.addEventListener('input', () => {
                const q = searchInput.value.toLowerCase();
                rows.forEach(r => {
                    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        });
    </script>
@endsection

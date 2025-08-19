@extends('supervisor.master')

@section('title', 'Groups List')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #169e51;
            --primary-dark: #128a46;
            --primary-light: #d1f2eb;
            --secondary-color: #6c757d;
            --light-bg: #f8f9fa;
            --dark-bg: #343a40;
            --text-dark: #2d3748;
            --text-light: #f8f9fa;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', 'Tajawal', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        /* Table Styling */
        .table-responsive {
            border-radius: 12px;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: var(--text-dark);
            min-width: 900px;
        }

        .table th {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 15px 12px;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: rgba(255, 255, 255, 0.2);
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
            border-top: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .table-hover tbody tr {
            transition: all 0.3s ease;
        }

        .table-hover tbody tr:hover {
            background: linear-gradient(to right, #f0fdf4, #dcfce7);
            box-shadow: var(--shadow-sm);
        }

        .table-hover tbody tr:hover td {
            color: var(--primary-dark);
        }

        /* Badges */
        .badge-time {
            font-size: 0.75rem;
            padding: 0.4em 0.8em;
            font-weight: 600;
            border-radius: 20px;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-sm);
            white-space: nowrap;
        }

        .badge-start {
            background: linear-gradient(135deg, #e6f7ff, #b3e0ff);
            color: #0d6efd;
        }

        .badge-end {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #dc3545;
        }

        /* Text & Colors */
        .text-green {
            color: var(--primary-dark);
            font-weight: 700;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: var(--shadow-sm);
        }

        .btn-action:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: var(--shadow-md);
        }

        .btn-edit {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            border: none;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #d32f2f;
            border: none;
        }

        /* Page Title */
        .page-title {
            color: var(--primary-dark);
            font-weight: 800;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
            padding-bottom: 8px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), rgba(22, 158, 81, 0.3));
            border-radius: 2px;
            transform-origin: left;
            animation: titleUnderline 2s ease-in-out infinite alternate;
        }

        @keyframes titleUnderline {
            0% {
                transform: scaleX(0.8);
                opacity: 0.7;
            }

            100% {
                transform: scaleX(1.1);
                opacity: 1;
            }
        }

        /* Alert */
        .alert-success {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
            border: none;
            border-radius: 8px;
            box-shadow: var(--shadow-md);
            padding: 12px 20px;
            position: relative;
            overflow: hidden;
        }

        .alert-success::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: rgba(255, 255, 255, 0.3);
            animation: alertStrip 2s ease-in-out infinite;
        }

        @keyframes alertStrip {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(1000%);
            }
        }

        /* Responsive Design - Maintain Table Layout */
        @media (max-width: 992px) {
            .table-responsive {
                border: 1px solid #dee2e6;
                border-radius: 8px;
            }

            .table {
                min-width: 100%;
                font-size: 0.85rem;
            }

            .table th,
            .table td {
                padding: 10px 8px;
            }

            .badge-time {
                font-size: 0.7rem;
                padding: 0.3em 0.6em;
            }

            .action-btns {
                flex-direction: column;
                gap: 5px;
            }

            .btn-action {
                width: 28px;
                height: 28px;
                font-size: 0.8rem;
            }
        }

        /* Floating Add Button */
        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(22, 158, 81, 0.4);
            z-index: 100;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .floating-btn:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 8px 25px rgba(22, 158, 81, 0.5);
            animation: none;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(22, 158, 81, 0.7);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(22, 158, 81, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(22, 158, 81, 0);
            }
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Table Row Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .table-row-animation {
            animation: fadeIn 0.6s ease forwards;
            opacity: 0;
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown mx-4 mt-3"
            role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="container-fluid py-4 animate__animated animate__fadeIn">
        <div class="d-flex justify-content-center mb-4">
            <h1 class="page-title animate__animated animate__fadeInDown">قائمة المجموعات</h1>
        </div>

        <div class="card mx-lg-4 mx-2 animate__animated animate__fadeInUp">
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-hover m-0" id="datatable">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th>اسم المجموعة</th>
                                <th>المركز</th>
                                <th>المعلم</th>
                                <th width="100">المستوى</th>
                                <th width="120">وقت البدء</th>
                                <th width="120">وقت الانتهاء</th>
                                <th width="150">الأيام</th>
                                <th width="150">أنشئت في</th>
                                <th width="150">آخر تعديل</th>
                                <th width="120">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($groups as $index => $group)
                                <tr class="table-row-animation" style="animation-delay: {{ $index * 0.05 }}s">
                                    <td>{{ $group->id }}</td>
                                    <td class="fw-bold text-green">{{ $group->name }}</td>
                                    <td>{{ $group->center->name }}</td>
                                    <td>{{ $group->teacher->name }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $group->level }}</span></td>
                                    <td>
                                        <span class="badge badge-time badge-start">
                                            <i class="bi bi-clock me-1"></i>{{ $group->start_time }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-time badge-end">
                                            <i class="bi bi-clock me-1"></i>{{ $group->end_time }}
                                        </span>
                                    </td>
                                    <td><small>{{ $group->days }}</small></td>
                                    <td><small>{{ \Carbon\Carbon::parse($group->created_at)->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td><small>{{ \Carbon\Carbon::parse($group->updated_at)->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('supervisor.groups.edit', $group->id) }}"
                                                class="btn-action btn-edit" title="تعديل">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn-action btn-delete" data-toggle="modal"
                                                data-target="#delete{{ $group->id }}" title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                                <!-- delete_modal_group -->
                                <div class="modal fade" id="delete{{ $group->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close" style="position: absolute; left: 10px;">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h6 class="modal-title">حذف المجموعة</h6>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('supervisor.groups.destroy', $group->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-body">
                                                        <p>هل انت متاكد من عملية الحذف ؟</p><br>
                                                        <input class="form-control"
                                                            type="text" value="{{ $group->name }}" readonly>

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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- Floating Action Button -->
    {{-- <a href="{{ route('admin.groups.create') }}" class="floating-btn animate__animated animate__bounceIn">
                <i class="bi bi-plus-lg fs-4"></i>
            </a> --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>

    <script>
        // GSAP Animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate table rows with GSAP
            gsap.from('.table-row-animation', {
                duration: 0.6,
                y: 20,
                opacity: 0,
                stagger: 0.05,
                ease: "power2.out"
            });

            // Hover effect enhancement
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', () => {
                    gsap.to(row, {
                        duration: 0.3,
                        backgroundColor: '#f0fdf4',
                        boxShadow: '0 5px 15px rgba(0,0,0,0.1)',
                        ease: "power2.out"
                    });
                });

                row.addEventListener('mouseleave', () => {
                    gsap.to(row, {
                        duration: 0.3,
                        backgroundColor: 'white',
                        boxShadow: 'none',
                        ease: "power2.out"
                    });
                });
            });

            // Floating button animation
            const floatBtn = document.querySelector('.floating-btn');
            if (floatBtn) {
                floatBtn.addEventListener('mouseenter', () => {
                    gsap.to(floatBtn, {
                        duration: 0.3,
                        scale: 1.1,
                        boxShadow: '0 8px 25px rgba(22, 158, 81, 0.5)',
                        ease: "power2.out"
                    });
                });

                floatBtn.addEventListener('mouseleave', () => {
                    gsap.to(floatBtn, {
                        duration: 0.3,
                        scale: 1,
                        boxShadow: '0 5px 20px rgba(22, 158, 81, 0.4)',
                        ease: "power2.out"
                    });
                });
            }
        });
    </script>
@endsection

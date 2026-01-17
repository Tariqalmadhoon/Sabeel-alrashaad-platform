@extends('supervisor.master')

@section('title', 'قائمة التسميع')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #059669;
            --primary-dark: #059669;
            --row: #ffffff;
            --row-alt: #fbfdfb;
            --text: #1a1a1a;
        }

        .wrap-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .07);
        }

        .page-title {
            font-size: 2.1rem;
            font-weight: 900;
            color: var(--primary-dark);
        }

        .toolbar {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: .75rem;
            align-items: center;
            margin-bottom: .75rem;
        }

        .searchbox .form-control {
            font-size: 1rem;
            padding: .65rem .9rem;
            border-radius: 12px;
        }

        .table-responsive {
            border-radius: 12px;
            overflow: auto;
        }

        table.table {
            margin: 0;
            font-size: 1.02rem;
            color: var(--text);
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            color: #fff;
            font-size: .92rem;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 16px 14px;
            position: sticky;
            top: 0;
            z-index: 2;
            border: none;
        }

        .table tbody tr:nth-of-type(odd) td {
            background: var(--row-alt);
        }

        .table tbody td {
            background: var(--row);
            padding: 14px 12px;
            vertical-align: middle !important;
            border-top: 1px solid #eef1ee;
        }

        .table tbody tr:hover td {
            background: rgba(5, 150, 105, 0.05);
            transition: background .25s ease;
        }

        .badge-eval {
            padding: .38em .7em;
            border-radius: 999px;
            font-weight: 700;
            font-size: .9rem;
        }

        .eval-excellent {
            background: #e6f7ed;
            color: #059669;
        }

        .eval-good {
            background: #eaf3ff;
            color: #0b5ed7;
        }

        .eval-fair {
            background: #fff7e6;
            color: #b15a00;
        }

        .eval-weak {
            background: #ffebee;
            color: #b71c1c;
        }

        .badge-date {
            background: #eef6ff;
            color: #0b5ed7;
            border-radius: 10px;
            padding: .25rem .5rem;
            font-weight: 600;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        tbody tr {
            animation: fadeIn .35s ease both;
        }
    </style>

    <div class="container-fluid py-4">
        <div class="d-flex justify-content-center mb-3">
            <h1 class="page-title"><i class="bi bi-journal-text me-2"></i>قائمة التسميع</h1>
        </div>

        <div class="card wrap-card mx-lg-4 mx-2">
            <div class="card-body">

                <!-- شريط أدوات -->
                <div class="toolbar">
                    <div class="searchbox ms-auto">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input id="tableSearch" type="text" class="form-control"
                                placeholder="ابحث داخل الجدول (الطالب، المعلم، السورة...)">
                        </div>
                    </div>
                    <div class="text-muted small d-none d-md-block">
                        <i class="bi bi-info-circle me-1"></i> يتم البحث فوريًا بدون إعادة تحميل.
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="memor-table">

                        {{-- أمثلة بديلة آمنة --}}
<h1 class="h5">
    مركز: {{ Auth::user()->supervisedCenter?->name ?? 'غير مُعيَّن' }}
</h1>
{{-- أو عدّاد التسميعات --}}
<h1 class="h5">إجمالي التسميعات: {{ $memorizations->total() }}</h1>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الطالب</th>
                                <th>المعلم</th>
                                <th>السورة</th>
                                <th>من–إلى</th>
                                <th>التقييم</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($memorizations as $m)
                                <tr>
                                    <td class="fw-bold text-secondary">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold"><i class="bi bi-person me-1"></i>{{ $m->student->name ?? '—' }}
                                    </td>
                                    <td><i class="bi bi-award me-1"></i>{{ $m->teacher->name ?? '—' }}</td>
                                    <td>{{ $m->surah }}</td>
                                    <td><span class="badge badge-date">{{ $m->from_verse }}–{{ $m->to_verse }}</span></td>
                                    <td>
                                        @php
                                            $evalMap = [
                                                'excellent' => 'ممتاز',
                                                'good' => 'جيد',
                                                'fair' => 'متوسط',
                                                'weak' => 'ضعيف',
                                            ];
                                            $translatedEval = $evalMap[$m->evaluation] ?? '—';

                                            $evalClass = match ($m->evaluation) {
                                                'excellent' => 'badge-eval eval-excellent',
                                                'good' => 'badge-eval eval-good',
                                                'fair' => 'badge-eval eval-fair',
                                                'weak' => 'badge-eval eval-weak',
                                                default => 'badge-eval',
                                            };
                                        @endphp

                                        <span class="{{ $evalClass }}">
                                            {{ $translatedEval }}
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ \Carbon\Carbon::parse($m->date)->format('Y-m-d') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox me-2"></i> لا توجد تسميعات لعرضها.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                </div>
            </div>
        </div>
    </div>

    <script defer>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('tableSearch');
            const rows = Array.from(document.querySelectorAll('#memor-table tbody tr'));

            input?.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                rows.forEach(r => {
                    // تجاهل صف "لا توجد تسميعات"
                    if (r.querySelector('td[colspan]')) return;
                    const text = r.textContent.toLowerCase();
                    r.style.display = text.includes(q) ? '' : 'none';
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
@endsection

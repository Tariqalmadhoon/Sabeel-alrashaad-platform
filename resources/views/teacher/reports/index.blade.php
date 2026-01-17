@extends('teacher.master')
@section('title','تقاريري')

@section('content')
<style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: rgba(var(--teacher-green-rgb), 0.04);
        }

        /* Table Hover Effect */
        .table-hover tbody tr:hover {
            background-color: rgba(var(--teacher-green-rgb), 0.08) !important;
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Badge Styles */
        .badge {
            font-size: 0.8rem;
            padding: 0.35em 0.65em;
            border-radius: 12px;
            font-weight: 500;
        }

        /* Card Styling */
        .card {
            box-shadow: 0 4px 12px rgba(var(--teacher-green-rgb), 0.12);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Header Style for Card */
        .card-header {
            background: var(--teacher-green-gradient);
            color: white;
            border-bottom: none;

        }

        /* Button Hover Effect */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(var(--teacher-green-rgb), 0.2);
            transition: 0.3s;
        }

        /* Table Header and Row Styling */
        .table thead tr {
            background: linear-gradient(to right, rgba(var(--teacher-green-rgb), 0.08), rgba(var(--teacher-green-rgb), 0.16));
            transition: 0.3s;
        }



        .table th,
        .table td {
            border: none;
            color: var(--teacher-green-dark);
        }

        .table td {
            color: #424242;
        }

        .table th {
            color: var(--teacher-green-dark);
        }

        /* Success Message Styling */
        .alert-success {
            background-color: rgba(var(--teacher-green-rgb), 0.1);
            border-color: rgba(var(--teacher-green-rgb), 0.22);
            color: var(--teacher-green);
        }


        /* Responsive Table */
        .table-responsive {
            overflow-x: auto;
        }
        }
    </style>
<div class="container mt-3">
  
    <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color: #ffffff">
                        <i class="fas fa-users mr-2"></i> تقاريري
                    </h4>
                    <a href="{{ route('teacher.reports.create') }}" class="btn btn-light btn-sm">إضافة تقرير</a>
                </div>
 
    
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table">
      <thead><tr>
        <th>#</th><th>العنوان</th><th>النوع</th><th>الحالة</th><th>الفترة</th><th>أُرسل</th><th></th>
      </tr></thead>
      <tbody>
        @forelse($reports as $r)
          <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ strtoupper($r->type) }}</td>
            <td>
              @if($r->status=='pending')  <span class="badge bg-warning">قيد المراجعة</span>
              @elseif($r->status=='approved')<span class="badge bg-success">معتمد</span>
              @else                       <span class="badge bg-danger">مرفوض</span>
              @endif
            </td>
            <td>{{ optional($r->period_start)->format('Y-m-d') }} → {{ optional($r->period_end)->format('Y-m-d') }}</td>
            <td>{{ optional($r->submitted_at)->diffForHumans() }}</td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.reports.show',$r) }}">عرض</a></td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">لا توجد تقارير بعد.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $reports->links() }}
</div>
@endsection

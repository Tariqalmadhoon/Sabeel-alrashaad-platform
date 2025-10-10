@extends('teacher.master')
@section('title','تقاريري')

@section('content')
<style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5fef5;
        }

        /* Table Hover Effect */
        .table-hover tbody tr:hover {
            background-color: #f1f8e9 !important;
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
            box-shadow: 0 4px 12px rgba(34, 180, 41, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Header Style for Card */
        .card-header {
            background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
            color: white;
            border-bottom: none;

        }

        /* Button Hover Effect */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
            transition: 0.3s;
        }

        /* Table Header and Row Styling */
        .table thead tr {
            background: linear-gradient(to right, #e8f5e9, #c8e6c9);
            transition: 0.3s;
        }



        .table th,
        .table td {
            border: none;
            color: #1b5e20;
        }

        .table td {
            color: #424242;
        }

        .table th {
            color: #1b5e20;
        }

        /* Success Message Styling */
        .alert-success {
            background-color: #e8f5e9;
            border-color: #c8e6c9;
            color: #2e7d32;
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

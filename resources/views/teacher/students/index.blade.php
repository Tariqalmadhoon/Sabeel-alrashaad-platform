@extends('teacher.master')

@section('title', 'قائمة الطلاب')

@section('content')
<body class="bg-light-green" style="background-color: #EEEEEE;">

    <div class="container py-4">
        <div class="card shadow-sm" style="border: none; border-radius: 12px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center"
                 style="background: #D8D8D8; color: white; border-bottom: none;">
                <h4 class="mb-0" style="color: #16A34A">
                    <i class="fas fa-users mr-2"></i> قائمة الطلاب
                </h4>
                <a href="{{route('teacher.students.create')}}" class="btn btn-light btn-lg"
                   style="background-color: #16A34A; border: none; border-radius: 15px; color: #4A4A4A;">
                    <i class="fas fa-plus-circle mr-1"></i> إضافة طالب جديد
                </a>
            </div>
{{-- Search & Controls --}}
<div class="p-4" style="background-color: #f8fbf8;">
    <div class="input-group" style="max-width: 400px;">
        <input type="text" class="form-control" placeholder="بحث بالاسم أو البريد" 
               style="text-align: right; border-radius:10px; border-width: 4px; border-color: #EFEFEF; background-color: #F5F5F5; color: #9E9E9E;">
        <span class="input-group-text" 
              style="background-color: #9E9E9E; border-radius: 10px; border-color: #ccc; cursor: pointer;">
            <i class="fas fa-search" style="color: white;"></i>
        </span>
    </div>
</div>
            <div class="card-body" style="background-color: #f8fbf8;">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show"
                         style="background-color: #e8f5e9; border-color: #c8e6c9; color: #2e7d32;">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true" style="color: #2e7d32;">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover" style="border: none;" id="datatable">
                        <thead>
                            <tr>
                                <th width="6%" style="border: none;">#</th>
                                <th style="border: none;">اسم الطالب</th>
                                <th style="border: none; ">رقم الهاتف</th>
                                <th style="border: none;">تاريخ الميلاد</th>
                                <th style="border: none;">الجنس</th>
                                <th style="border: none;">العنوان</th>
                                <th width="15%" style="border: none;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr style="border-bottom: 1px solid #e0e0e0; background-color: white; transition: all 0.3s;">
                                    <td style="border: none; color: #424242;">{{ $loop->iteration }}</td>
                                    <td style="border: none; color: #2e7d32; font-weight: 500;">{{ $student->name }}</td>
                                    <td dir="ltr" style="border: none; color: #424242; direction: ltr; text-align: left;">{{ $student->phone }}</td>
                                    <td style="border: none; color: #424242;">{{ date('Y/m/d', strtotime($student->birth_date)) }}</td>
                                    <td style="border: none;">
                                        @if($student->gender == 'ذكر')
                                            <span class="badge" style="background-color: #a5d6a7; color: #1b5e20;">{{ $student->gender }}</span>
                                        @else
                                            <span class="badge" style="background-color: #81c784; color: white;">{{ $student->gender }}</span>
                                        @endif
                                    </td>
                                    <td style="border: none; color: #424242;">{{ Str::limit($student->address, 20) }}</td>
                                    <td style="border: none;">
                                        <a href="{{ route('teacher.students.profile', $student->id) }}"
                                           class="btn btn-sm"
                                           title="عرض الملف الشخصي"
                                           style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm" title="تعديل"
                                           style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5" style="border: none; color: #9e9e9e;">
                                        <i class="fas fa-user-graduate fa-3x mb-3" style="color: #c8e6c9;"></i><br>
                                        لا يوجد طلاب في هذه المجموعة.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students instanceof \Illuminate\Pagination\LengthAwarePaginator && $students->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $students->links('vendor.pagination.custom-green') }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: Cairo;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f8e9 !important;
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .badge {
            font-size: 0.8rem;
            padding: 0.35em 0.65em;
            border-radius: 12px;
            font-weight: 500;
        }
        .card {
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.1);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
        }
    </style>

</body>
@endsection

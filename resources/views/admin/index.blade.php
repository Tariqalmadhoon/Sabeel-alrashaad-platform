@extends('admin.master')
@section('content')
@section('title', 'Admin page')

<style>
 /* الشكل الأساسي للتبويبات */
.nav-tabs .nav-link {
  color: #1b4332; /* أخضر غامق للخط */
   border: none;
  border-radius: 8px 8px 0 0;
  margin: 0 5px;
  padding: 10px 20px;
   transition: all 0.3s ease;
}

/* هوفر احترافي */
.nav-tabs .nav-link:hover {
  background-color: #52b788; /* أخضر أنقى عند المرور */
  color: white;
  transform: translateY(-3px); /* يطلع لفوق شوي */
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
}

/* التبويب النشط */
.nav-tabs .nav-link.active {
  background-color: #40916c;
  color: white;
  font-weight: bold;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* التبويب المعطّل */
.nav-tabs .nav-link.disabled {
  color: #adb5bd;
  background-color: #f8f9fa;
  cursor: not-allowed;
}


</style>

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <div class="row">
        {{-- الإحصائيات --}}
        <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="clearfix">
                        <div class="float-left">
                            <span class="text-warning">
                                <i class="fas fa-building" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="float-right text-right">
                            <p class="card-text text-dark">عدد المراكز</p>
                            <h4>{{ \App\Models\Center::count() }}</h4>
                        </div>
                    </div>
                    <p class="text-muted pt-3 mb-0 mt-2 border-top">
                        <i class="fas fa-binoculars mr-1" aria-hidden="true"></i>
                        <a href="{{ route('admin.centers.index') }}" target="_blank">
                            <span class="text-danger">عرض البيانات</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="clearfix">
                        <div class="float-left">
                            <span class="text-warning">
                                <i class="fas fa-layer-group" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="float-right text-right">
                            <p class="card-text text-dark">عدد المجموعات</p>
                            <h4>{{ \App\Models\Group::count() }}</h4>
                        </div>
                    </div>
                    <p class="text-muted pt-3 mb-0 mt-2 border-top">
                        <i class="fas fa-binoculars mr-1" aria-hidden="true"></i>
                        <a href="{{ route('admin.groups.index') }}" target="_blank">
                            <span class="text-danger">عرض البيانات</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="clearfix">
                        <div class="float-left">
                            <span class="text-success">
                                <i class="fas fa-user-graduate highlight-icon" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="float-right text-right">
                            <p class="card-text text-dark">عدد الطلاب</p>
                            <h4>{{ \App\Models\Enrollment::count() }}</h4>
                        </div>
                    </div>
                    <p class="text-muted pt-3 mb-0 mt-2 border-top">
                        <i class="fas fa-binoculars mr-1" aria-hidden="true"></i>
                        <a href="{{ route('admin.enrollments.index') }}" target="_blank">
                            <span class="text-danger">عرض البيانات</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="clearfix">
                        <div class="float-left">
                            <span class="text-warning">
                                <i class="fas fa-chalkboard-teacher highlight-icon" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="float-right text-right">
                            <p class="card-text text-dark">عدد المعلمين</p>
                            <h4>{{ \App\Models\User::where('role', 'teacher')->count() }}</h4>
                        </div>
                    </div>
                    <p class="text-muted pt-3 mb-0 mt-2 border-top">
                        <i class="fas fa-binoculars mr-1" aria-hidden="true"></i>
                        <a href="{{ route('admin.getTeachers') }}" target="_blank">
                            <span class="text-danger">عرض البيانات</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- الجداول --}}
    <div class="row">
        <div style="height: 400px;" class="col-xl-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="tab nav-border" style="position: relative;">
                        <div class="d-block d-md-flex justify-content-between">
                            <div class="d-block w-100">
                                <h5 style="font-family: 'Cairo', sans-serif" class="card-title">اخر العمليات علي النظام</h5>
                            </div>
                            <div class="d-block d-md-flex">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li  class="nav-item">
                                        <a  class="nav-link" id="centers-tab" data-toggle="tab" href="#centers"
                                           role="tab" aria-controls="centers" aria-selected="false">المراكز</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="groups-tab" data-toggle="tab" href="#groups" role="tab"
                                           aria-controls="groups" aria-selected="false">المجموعات</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="teachers-tab" data-toggle="tab" href="#teachers"
                                           role="tab" aria-controls="teachers" aria-selected="false">المعلمين</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="students-tab" data-toggle="tab" href="#students"
                                           role="tab" aria-controls="students" aria-selected="true">الطلاب</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content" id="myTabContent">

                            {{-- students Table --}}
                            <div class="tab-pane fade active show" id="students" role="tabpanel" aria-labelledby="students-tab">
                                <div class="table-responsive mt-15">
                                    <table style="text-align: center" class="table center-aligned-table table-hover mb-0">
                                        <thead>
                                            <tr class="table-info text-danger">
                                                <th>#</th>
                                                <th>اسم الطالب</th>
                                                <th>المجموعة</th>
                                                <th>تاريخ التسجيل</th>
                                                <th>الحالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\Enrollment::latest()->take(5)->get() as $student)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $student->student?->name ?? '—' }}</td>
                                                    <td>{{ $student->group?->name ?? '—' }}</td>
                                                    <td>{{ $student->enrollment_date ?? '—' }}</td>
                                                    <td>
                                                        @php $status = $student->status ?? null; @endphp
                                                        @if ($status === 'active')
                                                            <span class="badge badge-pill badge-success">{{ $status }}</span>
                                                        @elseif($status)
                                                            <span class="badge badge-pill badge-danger">{{ $status }}</span>
                                                        @else
                                                            <span class="badge badge-pill badge-secondary">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="alert-danger" colspan="5">لاتوجد بيانات</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- teachers Table --}}
                            <div class="tab-pane fade" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                                <div class="table-responsive mt-15">
                                    <table style="text-align: center" class="table center-aligned-table table-hover mb-0">
                                        <thead>
                                            <tr class="table-info text-danger">
                                                <th>#</th>
                                                <th>اسم المعلم</th>
                                                <th>البريد الالكتروني</th>
                                                <th>رقم الهاتف</th>
                                                <th>تاريخ الميلاد</th>
                                                <th>العنوان</th>
                                                <th>تاريخ التسجيل</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\User::where('role','teacher')->latest()->take(5)->get() as $teacher)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $teacher->name ?? '—' }}</td>
                                                    <td>
                                                        <i class="bi bi-envelope-at"></i>
                                                        {{ $teacher->email ?? '—' }}
                                                    </td>
                                                    <td>
                                                        @if(!empty($teacher->phone))
                                                            <i class="bi bi-telephone-fill"></i> {{ $teacher->phone }}
                                                        @else
                                                            لا يوجد رقم هاتف
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($teacher->birth_date))
                                                            <i class="bi bi-calendar3"></i>{{ $teacher->birth_date }}
                                                        @else
                                                            لا يوجد تاريخ ميلاد
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($teacher->address))
                                                            <i class="bi bi-geo-alt-fill"></i>{{ $teacher->address }}
                                                        @else
                                                            لا يوجد عنوان
                                                        @endif
                                                    </td>
                                                    <td class="text-success">
                                                        {{ $teacher->created_at ? $teacher->created_at : '—' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="alert-danger" colspan="7">لاتوجد بيانات</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- centers Table --}}
                            <div class="tab-pane fade" id="centers" role="tabpanel" aria-labelledby="centers-tab">
                                <div class="table-responsive mt-15">
                                    <table style="text-align: center" class="table center-aligned-table table-hover mb-0">
                                        <thead>
                                            <tr class="table-info text-danger">
                                                <th>#</th>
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\Center::latest()->take(5)->get() as $center)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td class="text-success fw-bold">{{ $center->name ?? '—' }}</td>
                                                    <td class="text-success fw-bold">
                                                        {{ $center->supervisor?->name ?? 'لا يوجد مشرف' }}
                                                    </td>
                                                    <td>{{ $center->location ?? '—' }}</td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit($center->description ?? '', 40) }}
                                                    </td>
                                                    <td>
                                                        @if(!empty($center->contact_phone))
                                                            <i class="bi bi-telephone-fill"></i> {{ $center->contact_phone }}
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($center->contact_email))
                                                            <i class="bi bi-envelope-at"></i> {{ $center->contact_email }}
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success badge-time" style="color:white;">
                                                            {{ $center->opening_time ?? '—' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger badge-time" style="color:white;">
                                                            {{ $center->closing_time ?? '—' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $center->created_at
                                                            ? \Carbon\Carbon::parse($center->created_at)->format('Y-m-d H:i')
                                                            : '—' }}
                                                    </td>
                                                    <td>
                                                        {{ $center->updated_at
                                                            ? \Carbon\Carbon::parse($center->updated_at)->diffForHumans()
                                                            : '—' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="alert-danger" colspan="11">لاتوجد بيانات</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- groups Table --}}
                            <div class="tab-pane fade" id="groups" role="tabpanel" aria-labelledby="groups-tab">
                                <div class="table-responsive mt-15">
                                    <table style="text-align: center" class="table center-aligned-table table-hover mb-0">
                                        <thead>
                                            <tr class="table-info text-danger">
                                                <th>#</th>
                                                <th>اسم المجموعة</th>
                                                <th>المركز</th>
                                                <th>مشرف المركز</th>
                                                <th>المعلم</th>
                                                <th>المستوى</th>
                                                <th>وقت البدء</th>
                                                <th>وقت الانتهاء</th>
                                                <th>الأيام</th>
                                                <th>أنشئت في</th>
                                                <th>آخر تعديل</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\Group::latest()->take(10)->get() as $group)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td class="fw-bold text-green">{{ $group->name ?? '—' }}</td>
                                                    <td>{{ $group->center?->name ?? '—' }}</td>
                                                    <td>{{ $group->center?->supervisor?->name ?? '—' }}</td>
                                                    <td>{{ $group->teacher?->name ?? '—' }}</td>
                                                    <td>{{ $group->level ?? '—' }}</td>
                                                    <td>
                                                        <span class="badge bg-success text-white">
                                                            {{ $group->start_time ?? '—' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger text-white">
                                                            {{ $group->end_time ?? '—' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $group->days ?? '—' }}</td>
                                                    <td>
                                                        {{ $group->created_at
                                                            ? \Carbon\Carbon::parse($group->created_at)->format('Y-m-d H:i')
                                                            : '—' }}
                                                    </td>
                                                    <td>
                                                        {{ $group->updated_at
                                                            ? \Carbon\Carbon::parse($group->updated_at)->diffForHumans()
                                                            : '—' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="alert-danger" colspan="11">لاتوجد بيانات</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div> {{-- /tab-content --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

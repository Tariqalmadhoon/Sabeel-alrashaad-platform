{{-- @extends('teacher.master')

@section('title', 'قائمة الطلاب - سجل الحفظ والتقييم')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">📖 سجل حفظ وتقييم الطلاب</h2>

     <div class="card mb-4">
        <div class="card-header text-center">إضافة سجل تسميع جديد</div>
        <div class="card-body">
            <form action="#" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                    <div class="mb-3">
    <label class="form-label">اسم الطالب</label>
    <select class="form-control" name="student_id" required>
        <option value="">-- اختر الطالب --</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}">{{ $student->name }}</option>
        @endforeach
    </select>
</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">السورة</label>
                        <input type="text" class="form-control" name="surah" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">من الآية</label>
                        <input type="number" class="form-control" name="from_verse" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">إلى الآية</label>
                        <input type="number" class="form-control" name="to_verse" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الحالة</label>
                        <select class="form-control" name="status" required>
                            <option value="new">جديد</option>
                            <option value="memorized">محفوظ</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">التقييم</label>
                        <input type="number" class="form-control" name="evaluation" min="1" max="10" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">ملاحظات</label>
                    <textarea class="form-control" name="notes" rows="2"></textarea>
                </div>

                <input type="hidden" name="teacher_id" value="{{ auth()->user()->id }}">

                <div class="text-center">
                    <button type="submit" class="btn btn-success">حفظ السجل</button>
                </div>
            </form>
        </div>
    </div>

     <div class="card">
        <div class="card-header text-center">قائمة السجلات المسجلة</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>اسم الطالب</th>
                        <th>السورة</th>
                        <th>من الآية</th>
                        <th>إلى الآية</th>
                        <th>الحالة</th>
                        <th>الملاحظات</th>
                        <th>التاريخ</th>
                        <th>اليوم</th>
                        <th>التقييم</th>
                        <th>تاريخ التسجيل</th>
                        <th>آخر تحديث</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memorizations as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->student->name }}</td>
                        <td>{{ $record->surah }}</td>
                        <td>{{ $record->from_verse }}</td>
                        <td>{{ $record->to_verse }}</td>
                        <td>{{ $record->status == 'new' ? 'جديد' : 'محفوظ' }}</td>
                        <td>{{ $record->notes }}</td>
                        <td>{{ \Carbon\Carbon::parse($record->date)->format('Y-m-d') }}</td>
                        <td>{{ \Carbon\Carbon::parse($record->date)->translatedFormat('l') }}</td>
                        <td>{{ $record->evaluation }}</td>
                        <td>{{ $record->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $record->updated_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($memorizations->isEmpty())
                <div class="alert alert-warning text-center mt-3">لا توجد سجلات حالياً</div>
            @endif
        </div>
    </div>
</div>
@endsection



 --}}




@extends('teacher.master')

@section('title', 'تسجيل تسميع الطلاب')

@section('content')

    <style>
        .gradient-badge {
            background: var(--teacher-green-gradient, linear-gradient(135deg, #059669 0%, #10b981 55%, #34d399 100%));
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 1rem;
            font-weight: bold;
            box-shadow: 0 0 6px rgba(5, 150, 105, 0.5);
            margin-right: 0.5rem;
        }

        .gradient-badge:hover {
            transform: scale(1.05);
            transition: all 0.3s ease;
        }
    </style>




    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    @if (session('success'))
        <div class="alert alert-success  alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="container mt-4">
        <h2 class="mb-4 text-center">تسجيل تسميع الطلاب حسب المجموعة</h2>

        {{-- عرض الطلاب في جدول مع خانات الادخال --}}
        <div class="card">
            <div class="card-header text-center">إضافة تسميع مباشر للطلاب</div>
            <div class="card-body table-responsive">
                <form action="{{ route('teacher.memorization.store') }}" method="POST">
                    @csrf
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>المجموعة</th>
                                <th>اليوم والتاريخ</th>
                                <th>السورة</th>
                                <th>من الآية</th>
                                <th>إلى الآية</th>
                                <th>الحالة</th>
                                <th>التقييم</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $index => $student)
                                <tr>


                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>
                                        @forelse ($student->groupsAsStudent as $g)
                                            <span class="badge bg-light text-dark">{{ $g->name }}</span>
                                        @empty
                                            <span class="text-muted">—</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <input type="date" class="form-control me-3 dateInput"
                                                name="data[{{ $student->id }}][date]">
                                            <span class="dayName gradient-badge"></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select class="form-control" name="data[{{ $student->id }}][surah]">
                                            <option value="">-- اختر السورة --</option>
                                            @foreach (config('quran.surahs') as $surah)
                                                <option value="{{ $surah }}">{{ $surah }}</option>
                                            @endforeach
                                        </select>
                                    </td>




                                    <td>
                                        <input type="number" class="form-control"
                                            name="data[{{ $student->id }}][from_verse]" placeholder="من">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control"
                                            name="data[{{ $student->id }}][to_verse]" placeholder="إلى">
                                    </td>
                                    <td>
                                        <select class="form-control" name="data[{{ $student->id }}][status]">
                                            <option value="">-- اختر --</option>
                                            <option value="new">جديد</option>
                                            <option value="memorized">محفوظ</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="data[{{ $student->id }}][evaluation]">
                                            <option value="good">جيد</option>
                                            <option value="verygood">جيد جدا </option>
                                            <option value="excellent">ممتاز</option>
                                            <option value="weak">ضعيف</option>


                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="data[{{ $student->id }}][notes]"
                                            placeholder="ملاحظات">
                                    </td>
                                    <input type="hidden" name="data[{{ $student->id }}][student_id]"
                                        value="{{ $student->id }}">
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($students->isEmpty())
                        <div class="alert alert-warning text-center mt-3">لا يوجد طلاب لعرضهم حالياً</div>
                    @else
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-success">حفظ جميع السجلات</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>


    <script>
        const days = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

        document.querySelectorAll('.dateInput').forEach(input => {
            input.addEventListener('change', function() {
                const dateStr = this.value;
                const dayNameSpan = this.parentElement.querySelector('.dayName');
                if (dateStr) {
                    const date = new Date(dateStr);
                    const day = days[date.getDay()];
                    dayNameSpan.textContent = day;
                } else {
                    dayNameSpan.textContent = '';
                }
            });
        });
    </script>


@endsection

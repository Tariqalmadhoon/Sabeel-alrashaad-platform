@extends('admin.master')

@section('title', 'سجل الحضور')



@section('content')
<br>

 @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0" style="font-family: 'Cairo', sans-serif"> قائمة الحضور والغياب للطلاب
            </h4>
        </div>

    </div>
    <br>



    <h5 style="font-family: 'Cairo', sans-serif;color: red"> تاريخ اليوم : {{ date('Y-m-d') }}</h5><br>
    <form method="post" action="{{ route('admin.attendances.store') }}">
        @csrf
        <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
            style="text-align: center">
            <thead>
                <tr>
                <tr>
                    <th>#</th>
                    <th>الطالب</th>
                    <th>المجموعة</th>
                    <th>تاريخ اضافة الطالب</th>
                    <th>الحالة</th>
                    <th>ملاحظات</th>
                    <th>الخيارات</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $student->student->name }}</td>
                        <td>{{ $student->group->name }}</td>
                        <td>{{ $student->enrollment_date }}</td>
                        <td>{{ $student->status }}</td>
                        <td>
                            @if ($student->notes)
                                {{ $student->notes }}
                            @else
                                -
                            @endif
                        </td>


                        <td>

                            @if (isset($student->attendances()->where('date', date('Y-m-d'))->first()->student_id))
                                <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                    <input name="attendences[{{ $student->student_id }}]" disabled
                                        {{ $student->attendances()->first()->status === 'present' ? 'checked' : '' }}
                                        class="leading-tight" type="radio" value="present">
                                    <span class="text-success">حضور</span>
                                </label>

                                <label class="ml-4 block text-gray-500 font-semibold">
                                    <input name="attendences[{{ $student->student_id }}]" disabled
                                        {{ $student->attendances()->first()->status === 'absent' ? 'checked' : '' }}
                                        class="leading-tight" type="radio" value="absent">
                                    <span class="text-danger">غياب</span>
                                </label>
                                <label class="ml-4 block text-gray-500 font-semibold">
                                    <input name="attendences[{{ $student->student_id }}]" disabled
                                        {{ $student->attendances()->first()->status === 'excused' ? 'checked' : '' }}
                                        class="leading-tight" type="radio" value="excused">
                                    <span class="text-warning">تأخير</span>
                                </label>
                            @else
                                <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                    <input name="attendences[{{ $student->student_id }}]" class="leading-tight" type="radio"
                                        value="present">
                                    <span class="text-success">حضور</span>
                                </label>

                                <label class="ml-4 block text-gray-500 font-semibold">
                                    <input name="attendences[{{ $student->istudent_id }}]" class="leading-tight" type="radio"
                                        value="absent">
                                    <span class="text-danger">غياب</span>
                                </label>

                                <label class="ml-4 block text-gray-500 font-semibold">
                                    <input name="attendences[{{ $student->student_id }}]" class="leading-tight" type="radio"
                                        value="excused">
                                    <span class="text-warning">تأخير</span>
                                </label>
                            @endif

                            <input type="hidden" name="student_id[]" value="{{ $student->id }}">
                            <input type="hidden" name="group_id" value="{{ $student->group_id }}">


                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <P>
            <button class="btn btn-success" type="submit">تأكيد</button>
        </P>
    </form><br>
    <!-- row closed -->
@endsection

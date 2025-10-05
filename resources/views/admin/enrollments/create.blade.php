@extends('admin.master')
@section('title', 'تسجيل طالب جديد')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="height: 120vh;">
     <div class="card shadow w-75 mr-5" style="border-radius: 30px ; margin-top:40px;">
            <div class="card-body mr-3">
                <h2 class="pt-5 mr-5">تسجيل طالب جديد</h2>
<form method="POST" action="{{ route('admin.enrollments.store') }}">
    @csrf
   <div class="row mr-3 mt-4">
    <div class="form-group col-md-6 mb-3 ">
        <label>اسم الطالب</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group col-md-6 mb-3">
        <label>البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" required>
    </div>
</div>
<div class="row mr-3 mt-4">
    <div class="form-group col-md-6 mb-3">
    <label for="phone">رقم الهاتف</label>
    <input type="text" name="phone" class="form-control" required>
</div>

<div class="form-group col-md-6 mb-3">
    <label for="birth_date">تاريخ الميلاد</label>
    <input type="date" name="birth_date" class="form-control" required>
</div>
</div>
<div class="row mr-3 mt-4">

    <div class="form-group col-md-6 mb-3">
        <label>الجنس</label>
        <select name="gender" class="form-control" required>
            <option value="male">ذكر</option>
            <option value="female">أنثى</option>
        </select>
    </div>

        <div class="form-group col-md-6 mb-3">
        <label>المركز</label>
        <select name="center_id" id="center_id" class="form-control" required  onchange="console.log($(this).val())">
            <option value="" selected disabled>اختر مركزاً</option>
            @foreach($centers as $center)
                <option value="{{ $center->id }}">{{ $center->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group mr-3">
    <label for="address">العنوان</label>
    <input type="text" name="address" class="form-control" style="height: 50px; font-size: 1 rem;" required>
</div>

    <div class="form-group mr-3">
        <label>المجموعة</label>
        <select id="group_id" name="group_id" class="form-control" style="height: 50px; font-size: 1 rem;" required>

        </select>
    </div>

    <div class="form-group mr-3">
        <label>تاريخ التسجيل</label>
        <input type="date" name="enrollment_date" class="form-control" style="height: 50px; font-size: 1 rem;" required>
    </div>





    <div class="form-group mr-3">
        <label>الحالة</label>
        <select name="status" class="form-control" style="height: 50px; font-size: 1 rem;" required>
            <option value="1">active</option>
            <option value="2">inactive</option>

        </select>
    </div>


    <button type="submit" class="btn btn-primary">تسجيل</button>
</form>
            </div></div></div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#center_id').on('change', function() {
                var CenterId = $(this).val();
                if (CenterId) {
                    $.ajax({
                        url: "{{ URL::to('admin/centers/groups') }}/" + CenterId,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#group_id').empty();
                            $.each(data, function(key, value) {
                                $('#group_id').append('<option value="' +
                                    key + '">' + value + '</option>');
                            });
                        },
                    });

                } else {
                    console.log('AJAX load did not work');
                }
            });

        });

    </script>
@endsection

@extends('teacher.master')

@section('css')
<style>
    .profile-container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: all 0.3s ease;
    }

    .profile-container:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
        animation: fadeInDown 0.6s ease;
    }

    .profile-header h1 {
        color: #2c3e50;
        font-weight: 700;
        position: relative;
        display: inline-block;
    }

    .profile-header h1:after {
        content: '';
        position: absolute;
        width: 50%;
        height: 3px;
        background: var(--teacher-green-gradient, linear-gradient(135deg, #059669 0%, #10b981 55%, #34d399 100%));
        bottom: -10px;
        left: 25%;
        border-radius: 3px;
    }

    .profile-image-container {
        position: relative;
        margin: 0 auto 20px;
        width: 200px;
        height: 200px;
        transition: all 0.3s ease;
    }

    .profile-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .image-edit-label {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: #3498db;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(52, 152, 219, 0.5);
    }

    .image-edit-label:hover {
        background: #2980b9;
        transform: scale(1.1);
    }

    .prev-img-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(10px);
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .prev-img-modal.show {
        opacity: 1;
        display: flex;
        animation: fadeIn 0.3s ease;
    }

    .prev-img-modal img {
        width: 300px;
        height: 300px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        transform: scale(0.9);
        transition: all 0.3s ease;
    }

    .prev-img-modal.show img {
        transform: scale(1);
    }

    .close-modal {
        position: absolute;
        top: 30px;
        right: 30px;
        color: white;
        font-size: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-modal:hover {
        transform: rotate(90deg);
        color: #e74c3c;
    }

    .form-section {
        animation: fadeInUp 0.6s ease;
    }

    .form-section h4 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f1f1;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }

    .pass-wrapper {
        position: relative;
    }

    .pass-wrapper i {
        position: absolute;
        left: 15px;
        top: 15px;
        color: #7f8c8d;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pass-wrapper i:hover {
        color: #3498db;
    }

    #meter {
        width: 100%;
        height: 5px;
        margin-top: 5px;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    #meter::-webkit-progress-bar {
        background-color: #f1f1f1;
        border-radius: 5px;
    }

    #meter::-webkit-progress-value {
        border-radius: 5px;
        background: linear-gradient(to right, #e74c3c, #f39c12, #059669);
        transition: width 0.5s ease;
    }

    .textbox {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 5px;
        display: block;
    }

    .btn-success {
        background: var(--teacher-green-gradient, linear-gradient(135deg, #059669 0%, #10b981 100%));
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.4);
    }

    .alert {
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border: none;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .alert-danger {
        background-color: #ffecec;
        color: #e74c3c;
    }

    .alert-success {
        background-color: rgba(5, 150, 105, 0.1);
        color: var(--teacher-green-dark, #047857);
        border-color: rgba(5, 150, 105, 0.22);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile-image-container {
            width: 150px;
            height: 150px;
        }

        .prev-img-modal img {
            width: 250px;
            height: 250px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="profile-container">
        <div class="profile-header">
            <h1>الملف الشخصي</h1>
        </div>

        <form action="{{ route('teacher.profile_data') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="prev-img-modal">
                <span class="close-modal">&times;</span>
                <img src="https://via.placeholder.com/300x300" alt="">
            </div>

            <div class="row">
                <div class="col-md-4 col-lg-3">
                    <div class="profile-image-container">
                        @php
                            if($teacher->image) {
                                $src = asset('images/'.$teacher->image->path);
                            }else {
                                $src = 'https://ui-avatars.com/api/?background=random&name='.$teacher->name;
                            }
                        @endphp
                        <img title="انقر لعرض الصورة" class="profile-image" id="prevImg2" src="{{ $src }}" alt="">
                        <label for="image" class="image-edit-label">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" onchange="showImg(event)" name="image" id="image" style="display: none">
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="form-section">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('msg'))
                            <div class="alert alert-success">{{ session('msg') }}</div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الاسم</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $teacher->name) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" disabled value="{{ $teacher->email }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $teacher->phone) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">العنوان</label>
                                <input type="text" class="form-control" name="address" value="{{ old('address', $teacher->address) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الميلاد</label>
                                <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $teacher->birth_date) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">الجنس</label>
                                @php
                                    $gender = $teacher->gender ?? '';
                                @endphp
                                <select name="gender" class="form-control">
                                    <option value="male" {{ $gender === 'male' ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ $gender === 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                            </div>
                        </div>

                        <div class="password-section mt-4">
                            <h4><i class="fas fa-lock me-2"></i>تغيير كلمة المرور</h4>

                            <div class="mb-3">
                                <label class="form-label">كلمة المرور الحالية</label>
                                <div class="pass-wrapper">
                                    <input type="password" class="form-control" id="current" name="current_password">
                                    <i class="fas fa-eye toggle-password"></i>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">كلمة المرور الجديدة</label>
                                <div class="pass-wrapper">
                                    <input type="password" disabled id="password" class="form-control new" name="password">
                                    <i class="fas fa-eye toggle-password"></i>
                                </div>
                                <progress style="display: none" max="100" value="0" id="meter"></progress>
                                <span class="textbox"></span>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">تأكيد كلمة المرور</label>
                                <div class="pass-wrapper">
                                    <input type="password" disabled class="form-control new" name="password_confirmation">
                                    <i class="fas fa-eye toggle-password"></i>
                                </div>
                            </div>

                            <button class="btn btn-success"><i class="fas fa-save me-2"></i> حفظ التغييرات</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('title', 'الملف الشخصي')

@push('js')
<script>
    function showImg(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                $('#prevImg2').attr('src', event.target.result);
            };
            reader.readAsDataURL(file);
        }
    }

    // Show image modal
    $('.profile-image').click(function() {
        let url = $(this).attr('src');
        $('.prev-img-modal img').attr('src', url);
        $('.prev-img-modal').addClass('show');
    });

    // Close modal
    $('.close-modal, .prev-img-modal').click(function(e) {
        if (e.target === this || $(e.target).hasClass('close-modal')) {
            $('.prev-img-modal').removeClass('show');
        }
    });

    // Prevent modal close when clicking on image
    $('.prev-img-modal img').click(function(e) {
        e.stopPropagation();
    });

    // Check current password
    $('#current').blur(function() {
        if ($(this).val().length > 0) {
            $.ajax({
                url: '{{ route("teacher.check_password") }}',
                type: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    password: $('#current').val()
                },
                success: function(res) {
                    if(res) {
                        $('.new').prop('disabled', false)
                        $('#current').removeClass('is-invalid')
                        $('#current').addClass('is-valid')
                    } else {
                        $('.new').prop('disabled', true)
                        $('.new').val('')
                        $('#current').removeClass('is-valid')
                        $('#current').addClass('is-invalid')
                    }
                }
            });
        }
    });

    // Password strength meter
    var code = document.getElementById("password");
    var strengthbar = document.getElementById("meter");
    var display = document.getElementsByClassName("textbox")[0];

    code.addEventListener("keyup", function() {
        if(code.value.length > 0) {
            strengthbar.style.display = 'block';
        } else {
            strengthbar.style.display = 'none';
        }
        checkpassword(code.value);
    });

    function checkpassword(password) {
        var strength = 0;
        if (password.match(/[a-z]+/)) strength += 1;
        if (password.match(/[A-Z]+/)) strength += 1;
        if (password.match(/[0-9]+/)) strength += 1;
        if (password.match(/[$@#&!]+/)) strength += 1;

        if (password.length < 6) {
            display.innerHTML = "الحد الأدنى لعدد الأحرف هو 6";
        } else if (password.length > 12) {
            display.innerHTML = "الحد الأقصى لعدد الأحرف هو 12";
        } else {
            display.innerHTML = "";
        }

        switch (strength) {
            case 0: strengthbar.value = 0; break;
            case 1: strengthbar.value = 25; break;
            case 2: strengthbar.value = 50; break;
            case 3: strengthbar.value = 75; break;
            case 4: strengthbar.value = 100; break;
        }
    }

    // Toggle password visibility
    $('.toggle-password').click(function() {
        const input = $(this).siblings('input');
        const icon = $(this);

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
</script>
@endpush

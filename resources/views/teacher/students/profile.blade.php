


@extends('teacher.master')

@section('css')
<style>
    .prev-img {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        padding: 5px;
        border: 1px dashed #b8b8b8;
        cursor: pointer;
        transition: all .3s ease
    }
    .prev-img:hover {
        opacity: .8;
    }
    .prev-img-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #06060687;
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(8px);
    display: none;
}

.prev-img-modal img {
    width: 300px;
    height: 300px;
    border-radius: 50%;
    object-fit: cover
}

.pass-wrapper {
    position: relative;
}

.pass-wrapper i {
    position: absolute;
    right: 10px;
    top: 12px
}
</style>
@endsection

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">الصفحة الشخصية للطالب </h1>

<form action="{{ route('teacher.st_profile_data',$student->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('put')

<div class="prev-img-modal">
    <img src="https://via.placeholder.com/300x300" alt="">
</div>

<div class="row">
    <div class="col-md-3">
        @php
            if($student->image) {
                $src = asset('images/'.$student->image->path);
            }else {
                $src = 'https://ui-avatars.com/api/?background=random&name='.$student->name;
            }
        @endphp
        <div class="text-center">
            <img  title="Edit your photo" class="prev-img" id="prevImg1" src="{{ $src }}" alt="">
        <br>
        <label for="image" class=" mt-2 btn btn-sm btn-dark">Edit Image</label>
        <input type="file" onchange="showImg(event)" name="image" id="image" style="display: none">
        </div>
    </div>
    <div class="col-md-9">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('msg'))
            <div class="alert alert-success">{{ session('msg') }}</div>
        @endif
        <div class="mb-3">
            <label>Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $student->name) }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" disabled value="{{ $student->email }}">
        </div>


            <div class="mb-3">
            <label>phone</label>
            <input type="text" class="form-control" name="phone" value="{{ old('phone', $student->phone) }}">
        </div>


            <div class="mb-3">
            <label>address</label>
            <input type="text" class="form-control" name="address" value="{{ old('address', $student->address) }}">
        </div>


            <div class="mb-3">
            <label>Birth Date</label>
            <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}">
        </div>


<div class="mb-3">
    <label>الجنس</label>
    @php
        $gender = $student->gender ?? '';
    @endphp
    <select name="gender" class="form-control">
        <option value="male" {{ $gender === 'male' ? 'selected' : '' }}>ذكر</option>
        <option value="female" {{ $gender === 'female' ? 'selected' : '' }}>أنثى</option>
    </select>
</div>



        <button class="btn btn-success mb-4"><i class="fas fa-save"></i> Update</button>
    </div>
</div>
</form>

@endsection

@section('title', 'Dashboard')


@section('js')

<script>
    function showImg(e) {

        const file = e.target.files[0]

        if (file) {
            prevImg1.src = URL.createObjectURL(file)
        }
    }

    $('.prev-img').click(function() {
        let url = $(this).attr('src')

        $('.prev-img-modal img').attr('src', url)

        $('.prev-img-modal').css('display', 'flex')
    })

    $('.prev-img-modal').click(function() {
        $('.prev-img-modal').hide();
    })

    $('#current').blur(function() {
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
                }else {
                    $('.new').prop('disabled', true)
                    $('.new').val('')
                    $('#current').removeClass('is-valid')
                    $('#current').addClass('is-invalid')
                }
            }
        });
    })

    var code = document.getElementById("password");

var strengthbar = document.getElementById("meter");
var display = document.getElementsByClassName("textbox")[0];

code.addEventListener("keyup", function() {
    if(code.value.length > 0) {
        strengthbar.style.display = 'block'
    }else {
        strengthbar.style.display = 'none'
    }
  checkpassword(code.value);
});


function checkpassword(password) {
  var strength = 0;
  if (password.match(/[a-z]+/)) {
    strength += 1;
  }
  if (password.match(/[A-Z]+/)) {
    strength += 1;
  }
  if (password.match(/[0-9]+/)) {
    strength += 1;
  }
  if (password.match(/[$@#&!]+/)) {
    strength += 1;

  }

  if (password.length < 6) {
    display.innerHTML = "minimum number of characters is 6";
  }

  if (password.length > 12) {
    display.innerHTML = "maximum number of characters is 12";
  }

  switch (strength) {
    case 0:
      strengthbar.value = 0;
      break;

    case 1:
      strengthbar.value = 25;
      break;

    case 2:
      strengthbar.value = 50;
      break;

    case 3:
      strengthbar.value = 75;
      break;

    case 4:
      strengthbar.value = 100;
      break;
  }
}
    // $('#current').keyup(function() {
    //     if($(this).val().length > 0) {
    //         $('.new').prop('disabled', false)
    //     }else {
    //         $('.new').prop('disabled', true)
    //         $('.new').val('')
    //     }
    // })

    document.querySelector('.pass-wrapper i').onclick = () => {
        if(code.type == 'password') {
            code.type = 'text'
        }else {
            code.type = 'password'
        }

    }
</script>

@endsection













{{--

@extends('teacher.master')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    :root {
        --primary-color: #059669;
        --primary-light: rgba(5, 150, 105, 0.1);
        --primary-dark: #047857;
        --secondary-color: rgba(5, 150, 105, 0.04);
        --text-dark: #263238;
        --text-light: #546e7a;
    }

    body {
        background-color: var(--secondary-color);
        font-family: 'Tajawal', sans-serif;
    }

    .profile-card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(5, 150, 105, 0.12);
        overflow: hidden;
        border: none;
    }

    .profile-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        color: white;
        padding: 2rem;
        text-align: center;
    }

    .profile-avatar {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .avatar-edit {
        position: relative;
        display: inline-block;
    }

    .avatar-edit label {
        position: absolute;
        bottom: 10px;
        right: 0;
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary-dark);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .avatar-edit label:hover {
        background: white;
        transform: scale(1.1);
    }

    .avatar-modal {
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
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .avatar-modal.active {
        opacity: 1;
        visibility: visible;
    }

    .avatar-modal img {
        max-width: 80%;
        max-height: 80%;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .form-section {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
    }

    .form-label {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(5, 150, 105, 0.3);
    }

    .alert {
        border-radius: 8px;
        padding: 15px 20px;
    }

    .alert-success {
        background-color: rgba(5, 150, 105, 0.1);
        border-color: rgba(5, 150, 105, 0.22);
        color: var(--primary-dark);
    }

    .alert-danger {
        background-color: #ffebee;
        border-color: #ffcdd2;
        color: #c62828;
    }

    .password-strength {
        height: 5px;
        border-radius: 5px;
        margin-top: 5px;
        transition: all 0.3s ease;
    }

    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: var(--text-light);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile-avatar {
            width: 120px;
            height: 120px;
        }

        .form-section {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="profile-card">
        <div class="profile-header">
            <h2 class="mb-4"><i class="fas fa-user-graduate mr-2"></i> ملف الطالب</h2>

            <div class="avatar-edit">
                @php
                    $avatarSrc = $student->image ? asset('images/'.$student->image->path) :
                                'https://ui-avatars.com/api/?background='.substr(md5($student->id), 0, 6).'&color=fff&name='.urlencode($student->name);
                @endphp
                <img class="profile-avatar" id="profileAvatar" src="{{ $avatarSrc }}" alt="صورة الطالب">
                <label for="avatarInput">
                    <i class="fas fa-camera"></i>
                    <input type="file" id="avatarInput" name="image" style="display: none;" accept="image/*" onchange="previewImage(this)">
                </label>
            </div>

            <h4 class="mt-3 mb-0">{{ $student->name }}</h4>
            <p class="text-white-50">{{ $student->email }}</p>
        </div>

        <div class="form-section">
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <h5 class="alert-heading"><i class="fas fa-exclamation-circle mr-2"></i> يوجد أخطاء في المدخلات</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('msg'))
                <div class="alert alert-success mb-4">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('msg') }}
                </div>
            @endif

            <form action="{{ route('teacher.st_profile_data',$student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $student->name) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" disabled value="{{ $student->email }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone', $student->phone) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">تاريخ الميلاد</label>
                            <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">العنوان</label>
                            <input type="text" class="form-control" name="address" value="{{ old('address', $student->address) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">الجنس</label>
                            <select name="gender" class="form-control select2">
                                <option value="male" {{ ($student->gender ?? '') === 'male' ? 'selected' : '' }}>ذكر</option>
                                <option value="female" {{ ($student->gender ?? '') === 'female' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="fas fa-save mr-2"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Avatar Modal -->
<div class="avatar-modal" id="avatarModal">
    <img id="modalAvatar" src="" alt="صورة الطالب الكبيرة">
</div>

@endsection

@section('title', 'ملف الطالب')

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileAvatar').src = e.target.result;
                document.getElementById('modalAvatar').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            minimumResultsForSearch: Infinity,
            width: '100%'
        });

        // Avatar modal functionality
        const profileAvatar = document.getElementById('profileAvatar');
        const modalAvatar = document.getElementById('modalAvatar');
        const avatarModal = document.getElementById('avatarModal');

        // Show avatar in modal
        profileAvatar.addEventListener('click', function() {
            modalAvatar.src = this.src;
            avatarModal.classList.add('active');
        });

        // Close modal
        avatarModal.addEventListener('click', function() {
            this.classList.remove('active');
        });

        // Password strength check (if password field exists)
        if (document.getElementById("password")) {
            var code = document.getElementById("password");
            var strengthbar = document.getElementById("meter");
            var display = document.getElementsByClassName("textbox")[0];

            code.addEventListener("keyup", function() {
                if(code.value.length > 0) {
                    strengthbar.style.display = 'block'
                }else {
                    strengthbar.style.display = 'none'
                }
                checkpassword(code.value);
            });

            function checkpassword(password) {
                var strength = 0;
                if (password.match(/[a-z]+/)) {
                    strength += 1;
                }
                if (password.match(/[A-Z]+/)) {
                    strength += 1;
                }
                if (password.match(/[0-9]+/)) {
                    strength += 1;
                }
                if (password.match(/[$@#&!]+/)) {
                    strength += 1;
                }

                if (password.length < 6) {
                    display.innerHTML = "minimum number of characters is 6";
                }

                if (password.length > 12) {
                    display.innerHTML = "maximum number of characters is 12";
                }

                switch (strength) {
                    case 0:
                        strengthbar.value = 0;
                        break;
                    case 1:
                        strengthbar.value = 25;
                        break;
                    case 2:
                        strengthbar.value = 50;
                        break;
                    case 3:
                        strengthbar.value = 75;
                        break;
                    case 4:
                        strengthbar.value = 100;
                        break;
                }
            }
        }

        // Current password validation (if exists)
        if ($('#current').length) {
            $('#current').blur(function() {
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
                        }else {
                            $('.new').prop('disabled', true)
                            $('.new').val('')
                            $('#current').removeClass('is-valid')
                            $('#current').addClass('is-invalid')
                        }
                    }
                });
            });
        }
    });
</script>
@endsection  --}}


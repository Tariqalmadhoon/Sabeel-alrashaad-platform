@extends('admin.master')

@section('css')
<style>
    .profile-container {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }

    .profile-header {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .profile-image-container {
        position: relative;
        margin-bottom: 20px;
        text-align: center;
    }

    .profile-image {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        padding: 5px;
        border: 2px dashed #e0e0e0;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .profile-image:hover {
        transform: scale(1.03);
        border-color: #b8b8b8;
    }

    .image-edit-btn {
        margin-top: 15px;
        transition: all 0.3s ease;
    }

    .image-edit-btn:hover {
        transform: translateY(-2px);
    }

    .image-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(6, 6, 6, 0.87);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(8px);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .image-modal.active {
        opacity: 1;
        visibility: visible;
    }

    .image-modal img {
        width: 300px;
        height: 300px;
        border-radius: 50%;
        object-fit: cover;
        transform: scale(0.8);
        transition: all 0.3s ease;
    }

    .image-modal.active img {
        transform: scale(1);
    }

    .form-section {
        margin-bottom: 25px;
    }

    .form-section h4 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .form-control {
        border-radius: 5px;
        padding: 10px 15px;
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


     .pass-toggle {
        position: absolute;
        left: 10px;
        top: 12px;
        cursor: pointer;
        color: #7f8c8d;
        transition: all 0.3s ease;
    }



    [dir='ltr'] .pass-toggle {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
    color: #7f8c8d;
    transition: all 0.3s ease;
}

    .pass-toggle:hover {
        color: #3498db;
    }

    .password-meter {
        width: 100%;
        height: 5px;
        margin-top: 5px;
        display: none;
        border-radius: 5px;
        overflow: hidden;
    }

    .password-meter::-webkit-progress-bar {
        background-color: #f1f1f1;
        border-radius: 5px;
    }

    .password-meter::-webkit-progress-value {
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .password-strength-text {
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .submit-btn {
        padding: 10px 25px;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Validation styles */
    .is-valid {
        border-color: #2ecc71 !important;
    }

    .is-invalid {
        border-color: #e74c3c !important;
    }

    .alert {
        border-radius: 5px;
    }
</style>



@endsection

@section('content')
<div class="container-fluid">
    <div class="profile-container">
        <!-- Page Heading -->
        <h1 class="profile-header">Profile Settings</h1>

        <form action="{{ route('admin.profile_data') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="image-modal">
                <img src="https://via.placeholder.com/300x300" alt="Profile Preview">
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="profile-image-container">
                        @php
                            $src = $admin->image
                                ? asset('images/'.$admin->image->path)
                                : 'https://ui-avatars.com/api/?background=random&name='.$admin->name;
                        @endphp
                        <img class="profile-image" id="profileImage" src="{{ $src }}" alt="Profile Image" title="Click to view full size">
                        <br>
                        <label for="image" class="btn btn-dark image-edit-btn">
                            <i class="fas fa-camera mr-2"></i> Change Photo
                        </label>
                        <input type="file" onchange="previewImage(event)" name="image" id="image" style="display: none">
                    </div>
                </div>

                <div class="col-md-8">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('msg'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{ session('msg') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 form-section">
                            <label>Full Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $admin->name) }}" placeholder="Enter your full name">
                        </div>

                        <div class="col-md-6 form-section">
                            <label>Email Address</label>
                            <input type="email" class="form-control" disabled value="{{ $admin->email }}" placeholder="Your email address">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-section">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone', $admin->phone) }}" placeholder="Enter phone number">
                        </div>

                        <div class="col-md-6 form-section">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" value="{{ old('address', $admin->address) }}" placeholder="Your address">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-section">
                            <label>Birth Date</label>
                            <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $admin->birth_date) }}">
                        </div>

                        <div class="col-md-6 form-section">
                            <label>Gender</label>
                            @php
                                $gender = $admin->gender ?? '';
                            @endphp
                            <select name="gender" class="form-control">
                                <option value="male" {{ $gender === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ $gender === 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-section">
                        <h4><i class="fas fa-lock mr-2"></i> Password Update</h4>

                        <div class="mb-3">
                            <label>Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" name="current_password" placeholder="Enter current password">
                        </div>

                        <div class="mb-3">
                            <label>New Password</label>
                            <div class="pass-wrapper">
                                <input type="password" disabled id="newPassword" class="form-control" name="password" placeholder="Enter new password">
                                <i class="fas fa-eye pass-toggle"></i>
                            </div>
                            <progress class="password-meter" max="100" value="0" id="passwordMeter"></progress>
                            <span class="password-strength-text"></span>
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" disabled class="form-control" name="password_confirmation" placeholder="Confirm new password">
                        </div>
                    </div>

                    <button class="btn btn-success submit-btn">
                        <i class="fas fa-save mr-2"></i> Update Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('title', 'Profile Settings')

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Image preview and modal functionality
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#profileImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    }

    $('#profileImage').click(function() {
        const imageUrl = $(this).attr('src');
        $('.image-modal img').attr('src', imageUrl);
        $('.image-modal').addClass('active');
    });

    $('.image-modal').click(function() {
        $(this).removeClass('active');
    });

    // Password validation
    $('#currentPassword').blur(function() {
        const currentPassword = $(this).val();

        if (currentPassword.length === 0) {
            $('.new').prop('disabled', true);
            return;
        }

        $.ajax({
            url: '{{ route("admin.check_password") }}',
            type: 'post',
            data: {
                _token: '{{ csrf_token() }}',
                password: currentPassword
            },
            success: function(res) {
                if(res) {
                    $('.form-control[name="password"], .form-control[name="password_confirmation"]').prop('disabled', false);
                    $('#currentPassword').removeClass('is-invalid').addClass('is-valid');
                } else {
                    $('.form-control[name="password"], .form-control[name="password_confirmation"]').prop('disabled', true).val('');
                    $('#currentPassword').removeClass('is-valid').addClass('is-invalid');
                }
            }
        });
    });

    // Password strength meter
    $('#newPassword').on('keyup', function() {
        const password = $(this).val();
        const meter = $('#passwordMeter');
        const text = $('.password-strength-text');

        if(password.length > 0) {
            meter.css('display', 'block');
        } else {
            meter.css('display', 'none');
            text.text('');
            return;
        }

        let strength = 0;

        // Check for lowercase
        if(password.match(/[a-z]+/)) strength += 1;
        // Check for uppercase
        if(password.match(/[A-Z]+/)) strength += 1;
        // Check for numbers
        if(password.match(/[0-9]+/)) strength += 1;
        // Check for special chars
        if(password.match(/[$@#&!]+/)) strength += 1;

        // Length validation
        if(password.length < 6) {
            text.text('Password is too short (minimum 6 characters)').css('color', '#e74c3c');
        } else if(password.length > 12) {
            text.text('Password is too long (maximum 12 characters)').css('color', '#e74c3c');
        } else {
            text.text('').css('color', 'inherit');
        }

        // Update meter
        switch(strength) {
            case 0: meter.val(0); break;
            case 1: meter.val(25); break;
            case 2: meter.val(50); break;
            case 3: meter.val(75); break;
            case 4: meter.val(100); break;
        }

        // Update meter color
        if(strength < 2) {
            meter.css('background-color', '#e74c3c');
        } else if(strength < 4) {
            meter.css('background-color', '#f39c12');
        } else {
            meter.css('background-color', '#2ecc71');
        }
    });

    // Password toggle visibility
    $('.pass-toggle').click(function() {
        const input = $(this).siblings('input');
        const icon = $(this);

        if(input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
</script>
@endsection

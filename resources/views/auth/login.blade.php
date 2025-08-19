<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Nunito", sans-serif;
            color: rgba(0, 0, 0, 0.7);
            margin: 0;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* إضافة أنيميشين للنصوص والصورة عند تحميل الصفحة */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
                /* تجعل العناصر تبدأ من الأسفل */
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* إضافة تأثير zoom out للصورة */
        @keyframes zoomOut {
            0% {
                transform: scale(1.2);
                /* تبدأ الصورة أكبر */
            }

            100% {
                transform: scale(1);
                /* تعود الصورة إلى حجمها الطبيعي */
            }
        }

        .modal {
            opacity: 0;
            animation: fadeIn 0.2s ease-out forwards;
            /* تأثير fade-in مع حركة */
            animation-delay: 0.2s;
            /* تأخير بسيط */
        }

        .modal-container {
            display: flex;
            max-width: 920px;
            height: 550px;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            opacity: 0;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.16);
            transform: scale(0.95);
            /* يجعل العناصر تظهر بشكل أصغر قليلاً */
            animation: fadeIn 1.2s ease-out forwards;
        }

        .modal-left {
            flex: 1.5;
            padding: 60px 30px 40px;
            border: 2px solid #16A34A;
            margin: 50px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out forwards;
            opacity: 0;
            animation-delay: 0.3s;
            /* تأخير بسيط */
        }

        .modal-title {
            font-size: 25px;
            margin: 0;
            font-weight: 700;
            color: #16A34A;
            font-family: Cairo;
        }

        .modal-desc {
            color: #4A4A4A;
            font-family: Cairo;
            margin: 6px 0 30px 0;
        }

        .modal-right {
            flex: 2;
            font-size: 0;
            overflow: hidden;
            animation: fadeIn 1s ease-out forwards;
            opacity: 0;
            animation-delay: 0.5s;
            /* تأخير أكبر للصورة */
        }

        .modal-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: zoomOut 1.5s ease-out forwards;
            /* تطبيق تأثير ZoomOut */
        }

        .modal-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .modal-buttons a {
            color: #4A4A4A;
            font-weight: bold;
            text-decoration: none;
            font-size: 15px;
        }

        .sign-up {
            margin-top: 60px;
            font-size: 14px;
            text-align: center;
        }

        .sign-up a {
            color: #16A34A;
            text-decoration: underline;
        }

        .input-button {
            padding: 10px 20px;
            outline: none;
            border: 0;
            color: #fff;
            border-radius: 4px;
            background: #16A34A;
            font-family: "Nunito", sans-serif;
            transition: 0.3s;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .input-button:hover {
            background: #63b364;
        }

        .input-block {
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 10px;
            border: 2px solid #16A34A;
            border-radius: 7px;
            border-width: 3px;
            margin-bottom: 20px;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .input-block .input-label {
            position: absolute;
            top: -10px;
            left: 15px;
            background-color: #fff;
            padding: 0 5px;
            color: #16A34A;
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 400;
            font-size: 15px;
            line-height: 100%;
        }

        .input-block input {
            border: 0;
            outline: 0;
            font-size: 14px;
            font-family: "Nunito", sans-serif;
            padding-top: 4px;
            background-color: transparent;
        }

        .input-block input::placeholder {
            color: #ccc;
        }

        .input-block:focus-within {
            border-color: #16A34A;
        }

        .input-block:focus-within .input-label {
            color: #16A34A;
        }

        @media (max-width: 750px) {
            .modal-container {
                flex-direction: column;
                width: 95%;
                max-width: none;
                height: auto;
                margin: 10px;
                left: 0;
                top: 20px;
            }

            .modal-left {
                padding: 30px 20px;
                opacity: 1;
                animation-delay: 0.2s;
            }

            .modal-title {
                font-size: 22px;
            }

            .modal-desc {
                font-size: 14px;
                margin-bottom: 20px;
            }

            .input-block input {
                font-size: 16px;
                padding: 10px;
            }

            .input-label {
                font-size: 13px;
            }

            .modal-buttons {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                width: 100%;
            }

            .modal-buttons a {
                font-size: 14px;
            }

            .input-button {
                font-size: 16px;
                padding: 10px;
                width: 100%;
            }

            .modal-right {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="modal">
        <div class="modal-container">
            <div class="modal-left">
                <h1 class="modal-title">Welcome To Sabeel Alrashaad</h1>
                <p class="modal-desc">Please log in to continue.</p>
                <form id="login-form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="input-block">
                        <label for="email" class="input-label">Enter your Email</label>
                        <input type="email" id="email" name="email" placeholder="Email@gmail.com"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="input-block">
                        <label for="password" class="input-label">Enter your password</label>
                        <input type="password" id="password" name="password" placeholder="password" required>
                        @error('password')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="modal-buttons">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                        <button type="submit" class="input-button">Login</button>
                    </div>
                </form>
                <p class="sign-up">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
            </div>
            <div class="modal-right">
                <img src="{{ asset('assets/img/Muslim_children.jpg') }}" alt="Muslim_children">
            </div>
        </div>
    </div>

</body>

</html>

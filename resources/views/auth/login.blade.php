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
        }

        .modal {
            position: relative;
            left: 50%;
            top: 50px;
            transform: translateX(-50%);
            width: fit-content;
            height: auto;
            background: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: none;
        }

        .modal-container {
            display: flex;
            max-width: 920px;
            height: 550px;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            opacity: 1;
            pointer-events: auto;
            transition: none;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.16);
            transform: none;
        }

        .modal-title {
            font-size: 25px;
            margin: 0;
            font-weight: 700;
            color: #4E944F;
            font-family: Cairo;
            
             }
        

        .modal-desc {
             color: #4A4A4A;
            font-family: Cairo;
            margin: 6px 0 30px 0;
        }
        .modal-left {
            flex: 1.5;
            padding: 60px 30px 40px;
            border: 2px solid #81C784; 
            margin: 50px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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
            color: #4E944F;
            text-decoration: underline;
        }

        .input-button {
            padding: 10px 20px;
            outline: none;
            border: 0;
            color: #fff;
            border-radius: 4px;
            background: #4E944F;
            font-family: "Nunito", sans-serif;
            transition: 0.3s;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .input-button:hover {
            background: #63b364;
        }

        .input-block {
            position: relative; 
            display: flex;
            flex-direction: column;
            padding: 10px;
            border: 2px solid #a8d59d;
            border-radius: 7px;
            border-width: 3px;
            margin-bottom: 20px;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .input-block .input-label {
            position: absolute;
            top: -10px;
            left: 15px;
            background-color: #fff;
            padding: 0 5px;
            color: #4E944F;
            /* التعديلات هنا: تطبيق التنسيقات الجديدة */
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 400;
            font-size: 15px;
            line-height: 100%;
            letter-spacing: 0;
            text-transform: none; /* إزالة تحويل النص لأحرف كبيرة */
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
            border-color: #4E944F;
        }

        .input-block:focus-within .input-label {
            color: #4E944F;
        }

        .modal-right {
            flex: 2;
            font-size: 0;
            overflow: hidden;
            transition: none;
        }

        .modal-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: none;
            transition: none;
        }

        @media (max-width: 750px) {
            .modal-container {
                width: 95%;
                flex-direction: column;
                left: 2.5%;
                top: 20px;
                position: relative;
                margin-top: 20px;
            }

            .modal-left {
                padding: 30px 20px;
                transform: none;
                opacity: 1;
            }

            .modal-title {
                font-size: 24px;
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
                    <input type="email" id="email" name="email" placeholder="Email@gmail.com" value="{{ old('email') }}" required>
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
           <img src="{{asset('assets/img/Muslim_children.jpg')}}" alt="Muslim_children">
        </div>
    </div>
</div>

</body>
</html>
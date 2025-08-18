<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
  <style>
   
     * { box-sizing: border-box; }
        body {
            font-family: "Nunito", sans-serif;
            color: rgba(0, 0, 0, 0.7);
            margin: 0;
            background-color: #f8f9fa;
        }
    .container {
      height: 100vh;
      background-image: url('');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .modal {
      position: fixed;
      left: 0; top: 0;
      width: 100%; height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .modal-container {
      display: flex;
      flex-direction: row;
      max-width: 920px;
      height: 550px;
      width: 100%;
      border-radius: 10px;
      background: #fff;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }
   .modal-left {
            flex: 1.5;
            padding: 60px 30px 40px;
            border: 2px solid #16A34A; 
            margin: 50px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    .modal-right {
      flex: 2;
      overflow: hidden;
       margin-right: 15px;
       margin-left: 15px
    }
    .modal-right img {
      width: 100%;
      height: 100%;
      object-fit: contain;
     
   
    }
    .modal-title {
      font-size: 26px;
      font-weight: 600;
      color: #16A34A;
      margin-bottom: 10px;
      font-family: cairo;
    }
    .modal-desc {
      font-size: 14px;
      margin-bottom: 30px;
      color: #666;
      font-family: Cairo;
      font-style: SemiBold;

    }
        .input-block {
            position: relative; 
            display: flex;
            flex-direction: column;
            padding: 10px;
            border: 2px solid #16A34A;
            border-radius: 7px;
            border-width: 3px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .input-block .input-label {
            position: absolute;
            top: -10px;
            left: 15px;
            background-color: #fff;
            padding: 0 5px;
            color: #16A34A;
            font-family: 'Nunito', sans-serif;
            font-weight: 400;
            font-size: 15px;
            line-height: 100%;
            letter-spacing: 0;
            text-transform: none;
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
            color: #;
        }
    .input-button {
      padding: 10px 15px;
      border: none;
      color: #fff;
      background: #16A34A;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
      font-size: 16px;
    }
    .input-button:hover {
      background: #63b364;
    }
    .feedback {
      font-size: 13px;
      color: green;
      margin-bottom: 10px;
    }
    .error {
      font-size: 13px;
      color: red;
      margin-bottom: 10px;
    }
    @media(max-width: 768px) {
      .modal-container {
        flex-direction: column;
      }
      .modal-right {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="container"></div>

  <div class="modal">
    <div class="modal-container">
      <div class="modal-left">
        <h2 class="modal-title">Forgot your password?</h2>
        <p class="modal-desc">No problem. Enter your email address and <br>we’ll send you a reset link.</p>

        @if (session('status'))
          <div class="feedback">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
          @csrf
         
               <div class="input-block">
                    <label for="name" class="input-label">Email</label>
                    <input type="email" name="name" id="name" value="{{ old('name') }}" placeholder="Email" required>
                </div>
          @error('email')
            <div class="error">{{ $message }}</div>
          @enderror

          <button type="submit" class="input-button">Send Password Reset Link</button>
        </form>
      </div>
      <div class="modal-right">
        <img src="{{asset('assets/img/undraw_two-factor-authentication_8tds.svg')}}" alt="Two-factor authentication illustration">
      </div>
    </div>
  </div>
</body>
</html>

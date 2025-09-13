<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register page</title>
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
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    .modal {
      position: fixed;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 60px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      transition: 0.4s;
    }

    .modal-container {
      display: flex;
      max-width: 920px;
      height: 550px;
      width: 100%;
      border-radius: 10px;
      overflow: hidden;
      position: absolute;
      opacity: 0;
      pointer-events: none;
      transition: 0.3s;
      background: #fff;
      overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
      transform: translateY(100px);
    }

    .modal-title {
      font-size: 26px;
      margin: 0;
      font-weight: 400;
      color: #16A34A;
      font-family: Cairo;
    }

    .modal-desc {
      font-family: Cairo;ر
      margin: 6px 0 30px 0;
    }

    .modal-left {
      padding: 60px 30px 20px;
      background: #fff;
      flex: 1.5;
      transition: 0.5s;
      transform: translateY(80px);
      opacity: 0;
    }

    .modal-right {
      flex: 2;
      font-size: 0;
      overflow: hidden;
      transition: 0.3s;
    }

    .modal-right img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(2);
      transition: 1.2s;
    }

    .modal.is-open {
      height: 100%;
    }

    .modal.is-open .modal-container {
      opacity: 1;
      pointer-events: auto;
      transform: translateY(0) scale(1);
      transition: 0.6s;
    }

    .modal.is-open .modal-right img {
      transform: scale(1);
    }

    .modal.is-open .modal-left {
      transform: translateY(0);
      opacity: 1;
      transition-delay: 0.1s;
    }

    .modal-buttons {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-buttons a {
      color: #4A4A4A;
      text-decoration: none;
      font-weight: bold;
      font-size: 15px;
    }
    .modal-buttons a:hover {
            text-decoration: underline;
        }
    .sign-up {
      margin-top: 20px;
      font-size: 14px;
      text-align: center;
    }

    .sign-up a {
      color: #16A34A;
    }

    .input-button {
      padding: 8px 12px;
      outline: none;
      border: 0;
      color: #fff;
      border-radius: 4px;
      background: #16A34A;
      font-family: "Nunito", sans-serif;
      transition: 0.3s;
      cursor: pointer;
    }

    
      .input-button:hover {
          transform: translateY(-3px);
          box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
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
            border: 5px;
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
        width: 95%;
        flex-direction: column;
        left: 2.5%;
        top: 5%;
        position: absolute;
        transform: translateY(0);
      }

      .modal-left {
        padding: 30px 20px;
        transform: translateY(0);
        opacity: 1;
      }

      .modal-right {
        display: none;
      }

      .modal-buttons {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
      }

      .input-button {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="container"></div>

<div class="modal is-open">
  <div class="modal-container">
    <div class="modal-left">
      <h1 class="modal-title">Create a new account</h1>
      <p class="modal-desc">Please fill in your information <br>to register.</p>

      <form method="POST" action="{{ route('register') }}">
        @csrf
       <div class="input-block">
                    <label for="name" class="input-label">Enter your Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Full Name" required>
                </div>
                <div class="input-block">
                    <label for="email" class="input-label">Enter your Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email" required>
                </div>
                <div class="input-block">
                    <label for="password" class="input-label">Enter your password</label>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                </div>
                <div class="input-block">
                    <label for="password_confirmation" class="input-label">Confirm password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm password" required>
                </div>

                <div class="modal-buttons">
                    <a href="{{ route('login') }}">Already registered?</a>
                    <button type="submit" class="input-button">Register</button>
                </div>
      </form>

      @if ($errors->any())
        <div class="sign-up" style="color:red;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

     
    </div>

    <div class="modal-right">
      <img src="{{asset('assets/img/children_read.jpg')}}" alt="">
    </div>
  </div>
</div>

</body>
</html>

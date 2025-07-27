<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Nunito", sans-serif;
      margin: 0;
      color: rgba(0, 0, 0, 0.75);
    }
    .container {
      height: 100vh;
      background-image: url('https://images.unsplash.com/photo-1516575150278-77136aed6920?auto=format&fit=crop&w=1834&q=80');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .modal {
      position: fixed;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .modal-container {
      display: flex;
      max-width: 720px;
      width: 100%;
      border-radius: 10px;
      background: #fff;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }
    .modal-left {
      flex: 1.5;
      padding: 60px 30px;
    }
    .modal-right {
      flex: 2;
      overflow: hidden;
    }
    .modal-right img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .modal-title {
      font-size: 26px;
      font-weight: 600;
      color: #55311c;
      margin-bottom: 10px;
    }
    .modal-desc {
      font-size: 14px;
      margin-bottom: 30px;
      color: #555;
    }
    .input-block {
      display: flex;
      flex-direction: column;
      margin-bottom: 20px;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    .input-label {
      font-size: 12px;
      font-weight: bold;
      margin-bottom: 5px;
      color: #8c7569;
    }
    .input-block input {
      font-size: 14px;
      border: none;
      outline: none;
    }
    .input-button {
      padding: 10px 15px;
      border: none;
      color: #fff;
      background: #8c7569;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
      font-size: 16px;
    }
    .input-button:hover {
      background: #55311c;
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
        <h2 class="modal-title">Reset Your Password</h2>
        <p class="modal-desc">Enter your new password to regain access to your account.</p>

        <form method="POST" action="{{ route('password.store') }}">
          @csrf
          <!-- Token -->
          <input type="hidden" name="token" value="{{ $request->route('token') }}">

          <div class="input-block">
            <label for="email" class="input-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" required>
          </div>
          @error('email')
            <div class="error">{{ $message }}</div>
          @enderror

          <div class="input-block">
            <label for="password" class="input-label">Password</label>
            <input type="password" id="password" name="password" required>
          </div>
          @error('password')
            <div class="error">{{ $message }}</div>
          @enderror

          <div class="input-block">
            <label for="password_confirmation" class="input-label">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
          </div>
          @error('password_confirmation')
            <div class="error">{{ $message }}</div>
          @enderror

          <button type="submit" class="input-button">Reset Password</button>
        </form>
      </div>

      <div class="modal-right">
        <img src="https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?auto=format&fit=crop&w=1000&q=80" alt="Security">
      </div>
    </div>
  </div>
</body>
</html>

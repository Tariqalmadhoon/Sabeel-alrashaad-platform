<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm Password</title>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
  <style>
     * { box-sizing: border-box; }
    body {
      font-family: "Nunito", sans-serif;
      margin: 0;
      color: rgba(0, 0, 0, 0.8);
    }
    .container {
      height: 100vh;
      background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1834&q=80');
      background-size: cover;
      background-position: center;
    }
    .modal {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .modal-container {
      max-width: 480px;
      width: 100%;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
      padding: 40px 30px;
    }
    .modal-title {
      font-size: 26px;
      font-weight: 600;
      color: #16A34A;
      margin-bottom: 20px;
      font-family: cairo;
    }
    .modal-desc {
      font-size: 14px;
      margin-bottom: 25px;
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
      color: #16A34A;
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
      background: #16A34A;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
      font-size: 15px;
    }
    .input-button:hover {
      background: #63b364;
    }
    .error {
      font-size: 13px;
      color: red;
      margin-top: -10px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="container"></div>

  <div class="modal">
    <div class="modal-container">
      <h2 class="modal-title">Confirm Your Password</h2>
      <p class="modal-desc">
        This is a secure area of the application. Please confirm your password before continuing.
      </p>

      <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="input-block">
          <label for="password" class="input-label">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        @error('password')
          <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="input-button">Confirm</button>
      </form>
    </div>
  </div>
</body>
</html>

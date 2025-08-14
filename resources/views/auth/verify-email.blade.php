<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Email</title>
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
      background-image: url('https://images.unsplash.com/photo-1485217988980-11786ced9454?auto=format&fit=crop&w=1834&q=80');
      background-size: cover;
      background-position: center;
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
      max-width: 680px;
      width: 100%;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
      padding: 40px 30px;
    }
    .modal-title {
      font-size: 24px;
      font-weight: bold;
      color: #16A34A;
      margin-bottom: 10px;
    }
    .modal-desc {
      font-size: 14px;
      margin-bottom: 25px;
      color: #444;
    }
    .feedback {
      background-color: #d1fae5;
      color: #065f46;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 14px;
    }
    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
    }
    .btn {
      padding: 10px 20px;
      background: #16A34A;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn:hover {
      background: #63b364;
    }
    .link-button {
      background: transparent;
      border: none;
      color: #555;
      text-decoration: underline;
      cursor: pointer;
      font-size: 13px;
      padding: 0;
    }
  </style>
</head>
<body>
  <div class="container"></div>

  <div class="modal">
    <div class="modal-container">
      <h2 class="modal-title">Verify Your Email Address</h2>
      <p class="modal-desc">
        Thanks for signing up! Before getting started, could you verify your email address by clicking the link we just sent to you? If you didn’t receive the email, we’ll gladly send you another.
      </p>

      @if (session('status') == 'verification-link-sent')
        <div class="feedback">
          A new verification link has been sent to the email address you provided during registration.
        </div>
      @endif

      <div class="actions">
        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="btn">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="link-button">Log Out</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>

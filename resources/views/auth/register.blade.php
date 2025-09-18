<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>صفحة إنشاء حساب</title>

  <!-- خط عربي -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; }

    body{
      font-family: "Tajawal", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      color: rgba(0,0,0,.78);
      margin: 0;
      background:#f8f9fa;
      min-height: 100vh;
    }

    .container{
      height: 100vh;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    /* Animations */
    @keyframes fadeInUp {
      0%{ opacity:0; transform: translateY(30px); }
      100%{ opacity:1; transform: translateY(0); }
    }
    @keyframes zoomOut {
      0%{ transform: scale(1.2); }
      100%{ transform: scale(1); }
    }

    .modal{
      position: fixed; inset: 0;
      display: grid; place-items: center;
      padding: 20px;
    }

    .modal-container{
      display:flex;
      max-width: 920px;
      height: 550px;
      width:100%;
      border-radius: 12px;
      overflow: hidden;
      background:#fff;
      box-shadow: 0 15px 40px rgba(0,0,0,.18);
      transform: translateY(12px) scale(.98);
      opacity: 0;
      animation: fadeInUp .7s ease-out forwards;
    }

    .modal-left{
      flex:1.6;
      padding:60px 30px 24px;
      background:#fff;
      transform: translateY(16px);
      opacity:0;
      animation: fadeInUp .8s ease-out .15s forwards;
      border: 2px solid #16A34A1a;
      margin: 28px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,.07);
    }

    .modal-right{
      flex:2;
      font-size:0;
      overflow:hidden;
      background:#000;
      position: relative;
    }
    .modal-right img{
      width:100%; height:100%; object-fit:cover;
      transform: scale(1.1);
      opacity:.95;
      animation: zoomOut 1.2s ease-out .1s forwards;
    }

    .modal-title{
      font-size:26px; margin:0 0 6px; font-weight:700; color:#16A34A;
    }
    .modal-desc{
      margin: 6px 0 26px; color:#4A4A4A;
    }

    .input-block{
      position:relative;
      display:flex; flex-direction:column;
      gap:6px;
      padding:12px 12px 10px;
      border: 2px solid #16A34A;
      border-radius:10px;
      margin-bottom:18px;
      background:#fff;
      box-shadow: 0 4px 10px rgba(0,0,0,.06);
      transition: .25s;
    }
    .input-block .input-label{
      position:absolute;
      top:-11px; right:14px; /* RTL */
      padding:0 6px;
      background:#fff;
      color:#16A34A;
      font-size:14px; line-height:1;
    }
    .input-block input{
      border:0; outline:0; background:transparent;
      font-size:15px; color:#111827;
      padding:4px 2px 2px;
    }
    .input-block input::placeholder{ color:#b9b9b9; }
    .input-block:focus-within{ border-color:#16A34A; box-shadow:0 8px 20px rgba(22,163,74,.12); }

    /* أبقِ الحقول التقنية LTR */
    input[type="email"], input[type="password"]{
      direction:ltr; text-align:left;
    }

    .modal-buttons{
      display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:8px;
    }
    .modal-buttons a{
      color:#4A4A4A; text-decoration:none; font-weight:700; font-size:15px;
    }
    .modal-buttons a:hover{ text-decoration: underline; }

    .input-button{
      padding:10px 16px; border:0; border-radius:8px; color:#fff; background:#16A34A;
      cursor:pointer; transition:.2s; font-weight:700;
      box-shadow: 0 6px 16px rgba(22,163,74,.28);
    }
    .input-button:hover{ transform: translateY(-2px); box-shadow:0 10px 22px rgba(22,163,74,.35); }

    .sign-up{ margin-top:16px; font-size:14px; text-align:center; }
    .sign-up a{ color:#16A34A; text-decoration: underline; }

    /* Errors */
    .errors{ color:#d11; margin-top:10px; }
    .errors ul{ margin:0; padding-inline-start: 18px; }

    @media (max-width: 750px){
      .modal-container{
        height:auto; flex-direction:column; max-width: 560px;
      }
      .modal-left{ margin:18px; padding:28px 18px; }
      .modal-right{ display:none; }
      .input-button{ width:100%; }
      .modal-buttons{ flex-direction:column; align-items:stretch; }
    }
  </style>
</head>
<body>

<div class="container"></div>

<div class="modal">
  <div class="modal-container">
    <div class="modal-left">
      <h1 class="modal-title">إنشاء حساب جديد</h1>
      <p class="modal-desc">يرجى إدخال معلوماتك لإتمام التسجيل.</p>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="input-block">
          <label for="name" class="input-label">الاسم الكامل</label>
          <input type="text" id="name" name="name" placeholder="مثال: أحمد محمد"
                 value="{{ old('name') }}" required>
          @error('name') <small style="color:#d11;">{{ $message }}</small> @enderror
        </div>

        <div class="input-block">
          <label for="email" class="input-label">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" placeholder="name@example.com"
                 value="{{ old('email') }}" required>
          @error('email') <small style="color:#d11;">{{ $message }}</small> @enderror
        </div>

        <div class="input-block">
          <label for="password" class="input-label">كلمة المرور</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required>
          @error('password') <small style="color:#d11;">{{ $message }}</small> @enderror
        </div>

        <div class="input-block">
          <label for="password_confirmation" class="input-label">تأكيد كلمة المرور</label>
          <input type="password" id="password_confirmation" name="password_confirmation" placeholder="إعادة إدخال كلمة المرور" required>
        </div>

        <div class="modal-buttons">
          <a href="{{ route('login') }}">مسجّل بالفعل؟</a>
          <button type="submit" class="input-button">إنشاء الحساب</button>
        </div>
      </form>

      @if ($errors->any())
        <div class="errors">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>

    <div class="modal-right">
      <img src="{{ asset('assets/img/children_read.jpg') }}" alt="أطفال يقرأون">
    </div>
  </div>
</div>

</body>
</html>

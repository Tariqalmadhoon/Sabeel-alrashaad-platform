

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modal Example</title>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Nunito", sans-serif;
      color: rgba(0, 0, 0, 0.7);
      margin: 0;
    }

    .container {
      height: 200vh;
      background-image: url('https://images.unsplash.com/photo-1538137524007-21e48fa42f3f?ixlib=rb-0.3.5&auto=format&fit=crop&w=1834&q=80');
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
      background: rgba(51, 51, 51, 0.5);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      transition: 0.4s;
    }

    .modal-container {
      display: flex;
      max-width: 720px;
      width: 100%;
      border-radius: 10px;
      overflow: hidden;
      position: absolute;
      opacity: 0;
      pointer-events: none;
      transition: 0.3s;
      background: #fff;
      /* transform: translateY(100px) scale(0.4); */
      transform: translateY(100px);

    }

    .modal-title {
      font-size: 26px;
      margin: 0;
      font-weight: 400;
      color: #55311c;
    }

    .modal-desc {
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

    .modal-button {
      color: #7a6257;
      font-family: "Nunito", sans-serif;
      font-size: 18px;
      cursor: pointer;
      border: 0;
      outline: 0;
      padding: 10px 40px;
      border-radius: 30px;
      background: #fff;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.16);
      transition: 0.3s;
    }

    .modal-button:hover {
      background: rgba(255, 255, 255, 0.8);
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
      background: rgba(51, 51, 51, 0.85);
    }

    .modal.is-open .modal-button {
      opacity: 0;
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
      color: rgba(51, 51, 51, 0.6);
      font-size: 14px;
    }

    .sign-up {
      margin-top: 60px;
      font-size: 14px;
      text-align: center;
    }

    .sign-up a {
      color: #8c7569;
    }

    .input-button {
      padding: 8px 12px;
      outline: none;
      border: 0;
      color: #fff;
      border-radius: 4px;
      background: #8c7569;
      font-family: "Nunito", sans-serif;
      transition: 0.3s;
      cursor: pointer;
    }

    .input-button:hover {
      background: #55311c;
    }

    .input-label {
      font-size: 11px;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.7px;
      color: #8c7569;
      transition: 0.3s;
    }

    .input-block {
      display: flex;
      flex-direction: column;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      margin-bottom: 20px;
      transition: 0.3s;
    }

    .input-block input {
      border: 0;
      outline: 0;
      font-size: 14px;
      font-family: "Nunito", sans-serif;
      padding-top: 4px;
    }

    .input-block input::placeholder {
      color: #ccc;
    }

    .input-block:focus-within {
      border-color: #8c7569;
    }

    .input-block:focus-within .input-label {
      color: rgba(140, 117, 105, 0.8);
    }

    .icon-button {
      outline: 0;
      position: absolute;
      right: 10px;
      top: 12px;
      width: 32px;
      height: 32px;
      border: none;
      background: transparent;
      cursor: pointer;
    }

    .scroll-down {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      color: #7a6257;
      font-size: 32px;
      font-weight: 800;
    }

    .scroll-down svg {
      margin-top: 16px;
      width: 52px;
      fill: currentColor;
    }

@media (max-width: 750px) {
  .modal-container {
    width: 95%;
    flex-direction: column;
    left: 2.5%;
    top: 5%;
    position: absolute;
    transform: translateY(0); /* إزالة أي تحجيم أو تحريك */
  }

  .modal-left {
    padding: 30px 20px;
    transform: translateY(0);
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

<!-- أضف هذا داخل <body> -->
<div class="scroll-down">SCROLL DOWN
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
    <path d="M16 3C8.8 3 3 8.8 3 16s5.8 13 13 13 13-5.8 13-13S23.2 3 16 3zm0 2c6.1 0 11 4.9 11 11s-4.9 11-11 11S5 22.1 5 16 9.9 5 16 5zm-1 4v10.3l-4-4-1.4 1.4L16 23.1l6.4-6.4-1.4-1.4-4 4V9z"/>
  </svg>
</div>

<div class="container"></div>

<div class="modal">
  <div class="modal-container">
    <div class="modal-left">
      <h1 class="modal-title">Welcome!</h1>
      <p class="modal-desc">Please log in to continue.</p>
      <div class="input-block">


      <form id="login-form" method="POST" action="{{ route('login') }}">
    @csrf
 <div class="input-block">
     <label for="email" class="input-label">Email</label>
    <input type="email" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    @error('email')
        <small style="color: red;">{{ $message }}</small>
    @enderror
</div>




<div class="input-block">
    <label for="password" class="input-label">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" required>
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

     </div>
    <div class="modal-right">
      <img src="https://images.unsplash.com/photo-1512486130939-2c4f79935e4f?auto=format&fit=crop&w=1000&q=80" alt="">
    </div>
    <button class="icon-button close-button">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50">
        <path d="M25 3C12.9 3 3 12.9 3 25s9.9 22 22 22 22-9.9 22-22S37.1 3 25 3zm0 2c11 0 20 9 20 20s-9 20-20 20S5 36 5 25 14 5 25 5zm-8 11a1 1 0 0 0-.7 1.7l7.3 7.3-7.3 7.3a1 1 0 1 0 1.4 1.4l7.3-7.3 7.3 7.3a1 1 0 1 0 1.4-1.4l-7.3-7.3 7.3-7.3a1 1 0 0 0-1.4-1.4l-7.3 7.3-7.3-7.3a1 1 0 0 0-.7-.3z"/>
      </svg>
    </button>

  </div>
</div>


<button id="reopen-btn" class="input-button" style="display:none; position:fixed; bottom:20px; right:20px; z-index:999;">Open Login</button>

</body>


<script>
  const body = document.querySelector("body");
  const modal = document.querySelector(".modal");
  const closeButton = document.querySelector(".close-button");
  const scrollDown = document.querySelector(".scroll-down");
  const reopenBtn = document.getElementById("reopen-btn");
  let isOpened = false;

  function openModal() {
    modal.classList.add("is-open");
    body.style.overflow = "hidden";
    scrollDown.style.display = "none";
    reopenBtn.style.display = "none";
    isOpened = true;
  }

  function closeModal() {
    modal.classList.remove("is-open");
    body.style.overflow = "auto";
    scrollDown.style.display = "flex";
    reopenBtn.style.display = "block";
    isOpened = false; // يسمح بإعادة الفتح بالتمرير مجددًا
  }

  // فتح المودال عند التمرير لأول مرة
  window.addEventListener("scroll", () => {
    if (window.scrollY > window.innerHeight / 3 && !isOpened) {
      openModal();
    }
  });

  // زر الإغلاق (X)
  closeButton.addEventListener("click", closeModal);

  // زر إعادة الفتح اليدوي
  reopenBtn.addEventListener("click", openModal);

  // Esc لإغلاق المودال
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeModal();
    }
  });

</script>




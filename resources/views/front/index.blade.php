<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Tajawal Font -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet" />

  <!-- Font Awesome (أيقونات) -->
  <link rel="stylesheet" href="{{asset('front/assets/css/all.min.css')}}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <!-- أسلوب المشروع -->
  <link rel="stylesheet" href="{{asset('front/assets/css/style.css')}}" />
<style>
  .btn-success {
        background: #16A34A;
        color:white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
</style>

  <title>سبيل الرشاد</title>
</head>




<body>

  <!-- تخطي للمحتوى -->
  <a class="skip-link" href="#mainContent">تخطي إلى المحتوى</a>

  <!-- ===== Header / Navbar ===== -->
  <header class="site-header" role="banner">
    <nav class="navbar container" aria-label="القائمة الرئيسية">
      <div class="brand">
        <a href="{{route('front.index2')}}" class="logo" aria-label="سبيل الرشاد">سبيل الرشاد</a>
      </div>

      <button class="toggle-btn" aria-expanded="false" aria-controls="navMenu" aria-label="فتح/إغلاق القائمة">
        <i class="fa fa-bars"></i>
      </button>

      <ul id="navMenu" class="nav-list">
        <li><a href="#hero">الرئيسية</a></li>
        <li><a href="#about">من نحن</a></li>
        <li><a href="#services">الخدمات</a></li>
        <li><a href="#prayers">أوقات الصلاة</a></li>
        <li><a href="#news">الأخبار</a></li>
        <li><a href="#contact">تواصل معنا</a></li>
        <!-- <li><a href="#" class="btn btn-primary">تسجيل الدخول</a></li>
        <li><a href="#" class="btn btn-primary">التسجيل</a></li> -->
      </ul>

<div class="auth-area">
  @guest
    <a href="{{ route('login') }}" class="btn btn-success">تسجيل الدخول</a>
    <a href="{{ route('register') }}" class="btn btn-outline">التسجيل</a>
  @else
    <div class="dropdown user-dropdown" id="userDropdown">
      <button class="user-btn" type="button" aria-haspopup="true" aria-expanded="false">
        <img
          src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=64&background=random"
          alt="{{ auth()->user()->name }}" class="user-avatar">
        <span class="user-name">{{ auth()->user()->name }}</span>
        <i class="fa fa-chevron-down"></i>
      </button>

      <ul class="dropdown-menu" role="menu">
@auth
  @php
    $profileRoute = match (auth()->user()->role ?? null) {
      'admin'      => 'admin.profile',
      'supervisor' => 'supervisor.profile',
      'teacher'    => 'teacher.profile',
      'student'    => 'student.profile',
      default      => 'profile.show',   // غيّرها/احذفها لو مش مستخدمها
    };
  @endphp

  <li>
    <a href="{{ route($profileRoute) }}">
      <i class="fa fa-user"></i> الملف الشخصي
    </a>
  </li>
@endauth        <li class="divider"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout"><i class="fa fa-sign-out-alt"></i> تسجيل الخروج</button>
          </form>
        </li>
      </ul>
    </div>
  @endguest
</div>
    </nav>
  </header>

  <main id="mainContent">
    <!-- ===== Hero ===== -->
    <section class="hero" id="hero">
      <div class="container hero-inner">
        <h3 class="subtitle">مرحباً بكم في سبيل الرشاد</h3>
        <h1 class="title">منصة لإدارة أنشطة تحفيظ <br> القرآن الكريم</h1>

        <div class="hero-buttons">
          <a href="#about" class="btn btn-success vision-btn ">رؤيتنا</a>
          <a href="#about" class="btn btn-success mission-btn">الرسالة</a>
        </div>
      </div>
    </section>

    <!-- ===== About (من نحن / ما نقدمه) ===== -->
    <section id="about" class="about">
      <div class="container about-grid reveal">
        <div class="image-section">
          <img src="{{asset('front/img/about.png')}}" alt="طلاب يتعلمون عن بعد" loading="lazy">
        </div>

        <div class="text-section">
          <h2 class="section-title">من نحن</h2>
          <p class="lead">
            <span>نبني جيلاً مرتبطاً بالقرآن.</span> نسعى في أن نكون شريكاً فعالاً لمراكز تحفيظ القرآن الكريم
            والمؤسسات التعليمية، من خلال أدوات مبتكرة تسهل عملية التعليم والمتابعة حتى في أوقات الأزمات.
          </p>

          <h3 class="section-subtitle">ما نقدمه</h3>
          <p class="muted">
            • الإدارة الذكية لتنظيم الحلقات والمستخدمين ومؤشرات دراسة مستمرة<br>
            • الدعم التقني لبرامج حفظ ومراجعة القرآن الكريم<br>
            • المبادرات المجتمعية لتعزيز التواصل بين الأفراد والطلبة والمعلمين<br>
            • التدريب المستدام للمدرسين على التحديات من خلال التحول الرقمي
          </p>
        </div>
      </div>
    </section>

    <!-- ===== Vision & Mission ===== -->
    <section class="vision">
      <div class="container reveal">
        <h2 class="section-title center">رؤيتنا ورسالتنا</h2>

        <div class="vision-grid">
          <div class="card card-tilt " id="visionCard">
            <h3>رؤيتنا</h3>
            <p>
              جعل حفظ القرآن الكريم متاحاً للجميع في غزة رغم التحديات.
              نطمح لبناء مجتمع معرفي وروحي مستدام رغم الأزمات.
            </p>
          </div>

          <div class="card card-tilt" id="missionCard">
            <h3>رسالتنا</h3>
            <p>
              تمكين كل فرد في غزة من حفظ القرآن الكريم بسهولة وأمان
              عبر منصة تعليمية مبتكرة تتجاوز تحديات الأزمات.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Services ===== -->
    <section id="services" class="services">
      <div class="container reveal">
        <h2 class="section-title center">خدماتنا</h2>

        <div class="services-grid">
          <article class="service-card">
            <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i>
            <h3>التعليم والمتابعة عن بُعد</h3>
            <p>
              بيئة قريبة للتعلم من أي مكان، رفع الواجبات عبر الإنترنت، متابعة بين الطالب والمعلم مع إشراف أكاديمي لضمان
              الجودة.
            </p>
          </article>

          <article class="service-card">
            <i class="fas fa-lightbulb" aria-hidden="true"></i>
            <h3>إدارة الحلقات القرآنية</h3>
            <p>
              تسجيل منظم، جدولة الدروس، متابعة الحضور، وتقييم مستويات الحفظ والمراجعة بسيرٍ فعّال.
            </p>
          </article>

          <article class="service-card">
            <i class="fas fa-book-open" aria-hidden="true"></i>
            <h3>الإشراف المؤسسي والمسابقات</h3>
            <p>
              متابعة مركزية للأداء وتنظيم مسابقات تربوية لتعزيز التنافس والتحفيز.
            </p>
          </article>

          <article class="service-card">
            <i class="fas fa-globe" aria-hidden="true"></i>
            <h3>إدارة الموارد التعليمية</h3>
            <p>
              مكتبة إلكترونية غنية ومُنظَّمة للوصول السهل إلى الموارد والدروس الموثوقة.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== Prayer Times ===== -->
    <section id="prayers" class="prayers">
      <div class="container reveal">
        <div class="header-icon">
          <i class="fa-solid fa-bell" aria-hidden="true"></i>
          <h2 class="section-title">أوقات الصلاة</h2>
        </div>

        <div class="search-box" role="search">
          <input type="text" placeholder="ابحث عن مدينة" aria-label="ابحث عن مدينة">
          <button aria-label="بحث"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>

        <div class="main-grid">



          <div class="info-grid">
            <div class="current-time card card-1">
              <i class="fa-regular fa-clock" aria-hidden="true"></i>
              <p>الوقت الحالي</p>
              <span id="nowTime">04:24:05 PM</span>
            </div>
            <div class="next-prayer card card-2">
              <p>الصلاة القادمة : <strong>المغرب</strong></p>
              <p>الوقت المتبقي</p>
              <span id="countdown"></span>
            </div>

          </div>
          <div class="prayer-times card card-3">
            <div class="date">
              <i class="fa-regular fa-calendar fa-2x" aria-hidden="true"></i>
              <span>11 ربيع الأول 1447</span>
            </div>
            <div class="times">
  <div class="time-card">الفجر   <span id="p-fajr">--:--</span></div>
  <div class="time-card">الشروق  <span id="p-sunrise">--:--</span></div>
  <div class="time-card">الظهر   <span id="p-dhuhr">--:--</span></div>
  <div class="time-card">العصر   <span id="p-asr">--:--</span></div>
  <div class="time-card">المغرب  <span id="p-maghrib">--:--</span></div>
  <div class="time-card">العشاء  <span id="p-isha">--:--</span></div>
</div>

          </div>



        </div>
      </div>
    </section>






    <!-- الطلاب المتميزون خلال الشهر (جديد – معزول الأثر) -->
    <section id="top-students" class="top-students">
      <div class="ts-wrap reveal">
        <h2 class="ts-title">الطلاب المتميزون خلال الشهر</h2>
        <div class="ts-controls">
          <div class="ts-tabs" role="tablist">
            <button class="ts-tab is-active" data-filter="all" aria-selected="true">الكل</button>
            <button class="ts-tab" data-filter="hifz">الحفظ</button>
            <button class="ts-tab" data-filter="tajweed">التجويد</button>
            <button class="ts-tab" data-filter="attendance">الانضباط</button>
          </div>
          <label class="ts-sort">ترتيب:
            <select id="tsSort">
              <option value="rank">حسب الترتيب</option>
              <option value="score">حسب النقاط</option>
              <option value="name">الاسم</option>
            </select>
          </label>
        </div>

       <div id="tsGrid" class="ts-grid" aria-live="polite">
  @forelse ($studentsF as $nomination)
    @if ($nomination->status !== 'published') @continue @endif

    <article class="ts-card" data-tags="hifz attendance" data-score="96" data-rank="1">
      <div class="ribbon">#1</div>
      <div class="ts-media">
        <img src="{{ asset('front/img/1.jpg') }}" alt="صورة الطالب" loading="lazy" />
        <span class="badge badge-gold"><i class="fas fa-star"></i></span>
      </div>
      <div class="ts-body">
        <h3 class="ts-name">{{ $nomination->student->name ?? '—' }}</h3>
        <p class="ts-meta">مجموعة: {{ $nomination->group->name ?? '—' }}</p>
        <p class="ts-meta">المركز: {{ $nomination->center->name ?? '—' }}</p>
        <p class="ts-meta">الشهر: {{ $nomination->month }}</p>
        <div class="ts-meters">
          <div class="ring" data-val="96">
            <svg viewBox="0 0 36 36">
              <path class="bg" d="M18 2a16 16 0 1 1 0 32 16 16 0 1 1 0-32" />
              <path class="fg" d="M18 2a16 16 0 1 1 0 32 16 16 0 1 1 0-32" />
            </svg><span>96</span>
          </div>
          <div class="chips"><span class="chip">حفظ</span><span class="chip">انضباط</span></div>
        </div>
      </div>
    </article>
  @empty
    <p class="muted center">لا توجد ترشيحات منشورة حالياً.</p>
  @endforelse
</div>


      </div>
    </section>



    <!-- ===== Stats (Enhanced) ===== -->
    <section class="stats-section">
      <div class="container reveal">
        <h2 class="section-title  stats-h">الإحصائيات</h2>

        <div class="stats-grid">
          <!-- 1 -->
          <article class="stat-box card-tilt" aria-label="عدد الطلاب">
            <div class="stat-inner">
              <span class="spark"></span>
              <p class="title">الطلاب</p>
              <p class="count" data-target="100">+0</p>
            </div>
          </article>

          <!-- 2 -->
          <article class="stat-box card-tilt" aria-label="عدد المعلمين">
            <div class="stat-inner">
              <span class="spark"></span>
              <p class="title">المعلمون</p>
              <p class="count" data-target="100">+0</p>
            </div>
          </article>

          <!-- 3 -->
          <article class="stat-box card-tilt" aria-label="عدد المراكز">
            <div class="stat-inner">
              <span class="spark"></span>
              <p class="title">المراكز</p>
              <p class="count" data-target="100">+0</p>
            </div>
          </article>
        </div>
      </div>
    </section>


    <!-- ===== News ===== -->
    <section id="news" class="news">
      <div class="container reveal">
        <h2 class="section-title center">آخر الأخبار</h2>
        <p class="muted center">أحدث مقالاتنا وأخبارنا لعملائنا</p>

        <div class="news-grid">
            @foreach ($news as $ne )


          <article class="news-card">
       <img src="{{ asset('storage/'.$ne->cover_path) }}">
            <div class="card-content">
              <h3>{{$ne->title}}</h3>
              <div class="meta-bar">
                <span class="dot"></span>
                <span class="rule"></span>
              </div>
              <p>
               {{$ne->body}}
              </p>
            </div>
            <div class="card-footer">
              <span>by: {{$ne->author_id}}</span>
              <a href="#">Read More</a>
            </div>
          </article>

             @endforeach

        </div>
      </div>
    </section>

    <!-- ===== Contact ===== -->
    <section id="contact" class="contact-section">
      <div class="container reveal">
        <h2 class="section-title center">تواصل معنا</h2>
        <p class="subtitle center">نسعد بتواصلك معنا</p>

        <div class="contact-grid">
          <form class="contact-form" action="#" method="post" novalidate>
            <input type="text" placeholder="الاسم" required aria-label="الاسم">
            <input type="email" placeholder="البريد الإلكتروني" required aria-label="البريد الإلكتروني">
            <input type="tel" placeholder="رقم الجوال" required aria-label="رقم الجوال">
            <textarea placeholder="نص رسالتك" required aria-label="نص الرسالة"></textarea>
            <button type="submit" class="btn btn-success">إرسال</button>
          </form>

          <aside class="contact-info card">
            <h3>كن على تواصل دائماً معنا</h3>
            <p>
              يمكنك التواصل معنا في أي وقت لأي استفسار أو طلب خدمة. نحن هنا لمساعدتك.
            </p>
            <ul>
              <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> عنوانك هنا</li>
              <li><i class="fas fa-phone" aria-hidden="true"></i> ‪+972 595 429 095‬</li>
              <li><i class="fas fa-envelope" aria-hidden="true"></i> info@example.com</li>
            </ul>
          </aside>
        </div>

        <div class="circlee" aria-hidden="true"></div>
        <div class="circlee1" aria-hidden="true"></div>
      </div>
    </section>
  </main>

  <!-- ===== Footer ===== -->
  <footer class="footer">
    <div class="container footer-grid reveal">
      <div class="footer-about">
        <h3>كن جزءًا من رؤيتنا</h3>
        <p>نسعى لتقديم أفضل الخدمات التعليمية والتواصل الفعّال مع عملائنا الكرام.</p>
        <div class="social-icons">
          <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        </div>
      </div>

      <div class="footer-links">
        <h4>روابط سريعة</h4>
        <ul>
          <li><a href="#">الرئيسية</a></li>
          <li><a href="#about">من نحن</a></li>
          <li><a href="#services">الخدمات</a></li>
          <li><a href="#news">الأخبار</a></li>
          <li><a href="#contact">تواصل معنا</a></li>
        </ul>
      </div>

      <div class="footer-contact">
        <h4>معلومات التواصل</h4>
        <p>‪+972 595 429 095‬</p>
        <p>info@example.com</p>
        <p>تعلم - تشتغل - تطلع على</p>
      </div>
    </div>

    <div class="footer-bottom">جميع الحقوق محفوظة © 2025</div>
  </footer>

  <!-- Scripts -->

  <script src="{{asset('front/assets/js/main.js')}}"></script>
<script>
(() => {
  // ===== Config =====
  const API_URL = "{{ route('prayer.times') }}";
  const DEFAULT_CITY    = "{{ env('PRAYER_DEFAULT_CITY', 'Gaza') }}";
  const DEFAULT_COUNTRY = "{{ env('PRAYER_DEFAULT_COUNTRY', 'Palestine') }}";
  const TZ = "{{ env('PRAYER_TIMEZONE', 'Asia/Gaza') }}"; // ثابت لعرض الوقت وحساب العدّ

  // ===== Utils =====
  const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v ?? '--:--'; };

  // "HH:MM" -> 12h AM/PM
  function to12hEN(hhmm) {
    if (!hhmm) return '--:--';
    let [h, m] = hhmm.split(':').map(Number);
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return `${ampm} ${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}`;
  }

  // ساعة إنجليزية في منطقة زمنية محددة
  function startEnglishClock(targetId, tz = TZ) {
    const el = document.getElementById(targetId);
    if (!el) return;
    const tick = () => el.textContent = new Intl.DateTimeFormat('en-US', {
      hour:'2-digit', minute:'2-digit', second:'2-digit', hour12:true, timeZone: tz
    }).format(new Date());
    tick(); setInterval(tick, 1000);
  }

  // الآن بالدقائق منذ منتصف الليل في منطقة زمنية معينة
  function nowMinutesTZ(tz = TZ) {
    const s = new Intl.DateTimeFormat('en-GB', {
      hour:'2-digit', minute:'2-digit', hour12:false, timeZone: tz
    }).format(new Date()); // e.g. "23:05"
    const [H, M] = s.split(':').map(Number);
    return H * 60 + M;
  }

  // "HH:MM" -> دقائق
  const toMinutes = (hhmm) => {
    if (!hhmm) return 0;
    const [H, M] = hhmm.split(':').map(Number);
    return H * 60 + M;
  };

  // حساب الصلاة القادمة (فقط: فجر/ظهر/عصر/مغرب/عشاء)
  const PRAYER_LABELS_AR = { fajr:'الفجر', dhuhr:'الظهر', asr:'العصر', maghrib:'المغرب', isha:'العشاء' };

  function computeNextPrayerStrictTZ(timings, tz = TZ) {
    const schedule = [
      ['fajr',    timings.fajr],
      ['dhuhr',   timings.dhuhr],
      ['asr',     timings.asr],
      ['maghrib', timings.maghrib],
      ['isha',    timings.isha],
    ].filter(([,v]) => !!v);

    const nowMin = nowMinutesTZ(tz);
    let bestName = null, bestDeltaMin = 1441;

    for (const [name, hhmm] of schedule) {
      const tMin = toMinutes(hhmm);
      let delta = tMin - nowMin;
      if (delta <= 0) delta += 1440; // لفّ لليوم التالي
      if (delta < bestDeltaMin) { bestDeltaMin = delta; bestName = name; }
    }
    return { name: bestName, deltaMin: bestDeltaMin };
  }

  const fmtDiffEN = (ms) => {
    const h = Math.floor(ms/3600000);
    const m = Math.floor((ms%3600000)/60000);
    const s = Math.floor((ms%60000)/1000);
    return `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
  };

  function startCountdownStrict(timings, tz = TZ) {
    const labelEl = document.querySelector('.next-prayer p strong');
    const cdEl    = document.getElementById('countdown');
    if (!labelEl || !cdEl) return;

    let { name, deltaMin } = computeNextPrayerStrictTZ(timings, tz);
    labelEl.textContent = PRAYER_LABELS_AR[name] || '';
    let target = Date.now() + deltaMin * 60 * 1000; // نحسب بالفرق الدقيق بالدقائق

    const tick = () => {
      const diff = Math.max(0, target - Date.now());
      cdEl.textContent = fmtDiffEN(diff);
      if (diff <= 1000) {
        // انتقل للصلاة التالية مباشرة
        ({ name, deltaMin } = computeNextPrayerStrictTZ(timings, tz));
        labelEl.textContent = PRAYER_LABELS_AR[name] || '';
        target = Date.now() + deltaMin * 60 * 1000;
      }
    };
    tick(); setInterval(tick, 1000);
  }

  // ===== تعبئة الصفحة =====
  function render(data) {
    const t = data?.timings || {};
    // عيّن بطاقات المواقيت (اعرضها 12h EN)
    setText('p-fajr',    to12hEN(t.fajr));
    setText('p-sunrise', to12hEN(t.sunrise));
    setText('p-dhuhr',   to12hEN(t.dhuhr));
    setText('p-asr',     to12hEN(t.asr));
    setText('p-maghrib', to12hEN(t.maghrib));
    setText('p-isha',    to12hEN(t.isha));

    // التاريخ الهجري إن توفر
    const hijri = data?.date?.hijri;
    const dateSpan = document.querySelector('.date span');
    if (hijri && dateSpan) dateSpan.textContent = `${hijri.day} ${hijri.month?.ar} ${hijri.year}`;

    // شغّل الساعة والعدّ
    startEnglishClock('nowTime', TZ);
    startCountdownStrict(t, TZ);
  }

  // ===== استهلاك الـAPI (Laravel endpoint) =====
  function callApi(params) {
    const qs = new URLSearchParams(params).toString();
    return fetch(API_URL + '?' + qs).then(r => r.json());
  }

  // جرّب الموقع؛ إن رُفض الإذن استخدم مدينة افتراضية
  const baseParams = { city: DEFAULT_CITY, country: DEFAULT_COUNTRY };
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      pos => callApi({ lat: pos.coords.latitude, lng: pos.coords.longitude }).then(render).catch(() => callApi(baseParams).then(render)),
      _   => callApi(baseParams).then(render),
      { enableHighAccuracy:true, timeout:5000, maximumAge:600000 }
    );
  } else {
    callApi(baseParams).then(render);
  }
})();
</script>




</body>

</html>

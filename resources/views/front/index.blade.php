@extends('front.master')

@push('css')
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* ===== Scoped styles for WhatsApp Modal ===== */
        .wa-modal::backdrop { background: rgba(0,0,0,.35); }
        .wa-modal { border: none; padding: 0; width: min(92vw, 520px); border-radius: 16px; }
        .wa-card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.12); }
        .wa-header { display:flex; align-items:center; justify-content:space-between; padding:14px 16px;
                     background: linear-gradient(135deg,#e9f8f0,#d7f5e6); }
        .wa-header h3 { margin:0; font-weight:800; font-family:'Tajawal',sans-serif; }
        .wa-close { border:0; background:transparent; font-size:28px; line-height:1; cursor:pointer; opacity:.6; }
        .wa-close:hover{opacity:1}
        .wa-body { padding: 18px; }
        .wa-tabs { display:flex; gap:10px; margin-bottom:14px; }
        .wa-tab { flex:1; border:1px solid #a7e3c6; background:#fff; padding:10px 12px; border-radius:10px; cursor:pointer; font-weight:600; }
        .wa-tab.is-active { background:#22c55e; color:#fff; border-color:#22c55e; }
        .wa-qr-wrap { text-align:center; }
        .wa-qr { width:220px; height:220px; margin:0 auto; border:1px dashed #e5e7eb; border-radius:12px; display:grid; place-items:center; }
        .wa-hint { margin-top:8px; color:#6b7280; font-size:.9rem; }
        .wa-actions { display:grid; gap:10px; margin-top:16px; }
        .wa-btn { padding:10px 12px; border-radius:10px; border:1px solid transparent; cursor:pointer; text-align:center; font-weight:700; }
        .wa-btn-primary { background:#16a34a; color:#fff; }
        .wa-btn-outline { background:#fff; color:#374151; border-color:#d1d5db; }
        .wa-btn-outline:hover { background:#f9fafb }

        /* ===== Animations & Smoothness ===== */
        .wa-overlay{
            position:fixed; inset:0; background:rgba(0,0,0,.38);
            opacity:0; transition:opacity .28s ease; pointer-events:none; z-index:9998;
        }
        .wa-overlay.is-visible{ opacity:1; pointer-events:auto; }

        .wa-modal{ border:none; padding:0; width:min(92vw,520px); border-radius:16px; }
        .wa-card{
            background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.12);
            transform: translateY(12px) scale(.98); opacity:0;
            transition: transform .32s cubic-bezier(.22,.61,.36,1), opacity .32s ease;
        }
        .wa-modal.is-open .wa-card{
            transform: translateY(0) scale(1); opacity:1;
        }
        .wa-modal.is-closing .wa-card{
            transform: translateY(10px) scale(.985); opacity:0;
        }

        .wa-header{ display:flex; align-items:center; justify-content:space-between; padding:14px 16px;
            background:linear-gradient(135deg,#e9f8f0,#d7f5e6);
        }
        .wa-close{ border:0; background:transparent; font-size:28px; line-height:1; cursor:pointer; opacity:.6; transition:transform .18s ease, opacity .18s ease; }
        .wa-close:hover{ opacity:1; transform: rotate(90deg) }

        .wa-tabs{ display:flex; gap:10px; margin-bottom:14px; position:relative; }
        .wa-tab{ flex:1; border:1px solid #a7e3c6; background:#fff; padding:10px 12px; border-radius:10px; cursor:pointer; font-weight:600;
            transition: background .2s ease, color .2s ease, transform .18s ease;
        }
        .wa-tab:hover{ transform: translateY(-1px) }
        .wa-tab.is-active{ background:#22c55e; color:#fff; border-color:#22c55e; }

        .wa-qr{ width:220px; height:220px; margin:0 auto; border:1px dashed #e5e7eb; border-radius:12px; display:grid; place-items:center; }
        .wa-qr.pop-in{ animation: waPop .36s cubic-bezier(.2,.7,.35,1) }
        @keyframes waPop{
            0%{ transform:scale(.92); opacity:.0 }
            60%{ transform:scale(1.02); opacity:1 }
            100%{ transform:scale(1) }
        }

        .wa-btn{ padding:10px 12px; border-radius:10px; border:1px solid transparent; cursor:pointer; text-align:center; font-weight:700;
            transition: transform .12s ease, box-shadow .18s ease, opacity .18s ease;
        }
        .wa-btn:active{ transform: translateY(1px) }
        .wa-btn-primary{ background:#16a34a; color:#fff; }
        .wa-btn-primary:hover{ box-shadow:0 6px 14px rgba(22,163,74,.25) }
        .wa-btn-outline{ background:#fff; color:#374151; border-color:#d1d5db; }
        .wa-btn-outline:hover{ background:#f9fafb }
    </style>
@endpush

@section('content')

  <main id="mainContent">
    <!-- ===== Hero ===== -->
    <section class="hero" id="hero">
      <div class="hero-bg-overlay"></div>
      <div class="container hero-inner">
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
            <span class="hero-badge">مرحباً بكم في سبيل الرشاد</span>
            <h1 class="title">منصة لإدارة أنشطة تحفيظ <br> <span class="highlight">القرآن الكريم</span></h1>
            <p class="hero-desc">نظام متكامل يجمع بين التقنية والروحانية لتسهيل إدارة الحلقات ومتابعة الحفظ.</p>

            <div class="hero-buttons">
            <a href="#about" class="btn btn-primary vision-btn">رؤيتنا</a>
            <a href="#about" class="btn btn-outline mission-btn">الرسالة</a>
            </div>
        </div>
        <div class="hero-visual" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
            <!-- Optional: Add a hero image or illustration here if available in assets, otherwise keep it clean -->
        </div>
      </div>
    </section>

    <!-- ===== About (من نحن / ما نقدمه) ===== -->
    <section id="about" class="about">
      <div class="container about-grid">
        <div class="image-section" data-aos="fade-right" data-aos-duration="1000">
          <img src="{{asset('front/img/about-new.png')}}" alt="طلاب يتعلمون عن بعد" loading="lazy">
        </div>

        <div class="text-section" data-aos="fade-left" data-aos-duration="1000">
          <h2 class="section-title">من نحن</h2>
          <p class="lead">
            <span>نبني جيلاً مرتبطاً بالقرآن.</span> نسعى في أن نكون شريكاً فعالاً لمراكز تحفيظ القرآن الكريم
            والمؤسسات التعليمية، من خلال أدوات مبتكرة تسهل عملية التعليم والمتابعة حتى في أوقات الأزمات.
          </p>

          <h3 class="section-subtitle">ما نقدمه</h3>
          <ul class="features-list">
            <li><i class="fas fa-check-circle"></i> الإدارة الذكية لتنظيم الحلقات والمستخدمين</li>
            <li><i class="fas fa-check-circle"></i> الدعم التقني لبرامج حفظ ومراجعة القرآن الكريم</li>
            <li><i class="fas fa-check-circle"></i> المبادرات المجتمعية لتعزيز التواصل</li>
            <li><i class="fas fa-check-circle"></i> التدريب المستدام للمدرسين والتحول الرقمي</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ===== Vision & Mission ===== -->
    <section class="vision">
      <div class="container">
        <h2 class="section-title center" data-aos="fade-up">رؤيتنا ورسالتنا</h2>

        <div class="vision-grid">
          <div class="card card-tilt" id="visionCard" data-aos="fade-up" data-aos-delay="100">
            <div class="card-icon"><i class="fas fa-eye"></i></div>
            <h3>رؤيتنا</h3>
            <p>
              جعل حفظ القرآن الكريم متاحاً للجميع في غزة رغم التحديات.
              نطمح لبناء مجتمع معرفي وروحي مستدام رغم الأزمات.
            </p>
          </div>

          <div class="card card-tilt" id="missionCard" data-aos="fade-up" data-aos-delay="200">
             <div class="card-icon"><i class="fas fa-bullseye"></i></div>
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
      <div class="container">
        <h2 class="section-title center" data-aos="fade-up">خدماتنا</h2>

        <div class="services-grid">
          <article class="service-card" data-aos="fade-up" data-aos-delay="100">
            <div class="icon-wrapper"><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i></div>
            <h3>التعليم والمتابعة عن بُعد</h3>
            <p>
              بيئة قريبة للتعلم من أي مكان، رفع الواجبات عبر الإنترنت، متابعة بين الطالب والمعلم مع إشراف أكاديمي لضمان
              الجودة.
            </p>
          </article>

          <article class="service-card" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-wrapper"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
            <h3>إدارة الحلقات القرآنية</h3>
            <p>
              تسجيل منظم، جدولة الدروس، متابعة الحضور، وتقييم مستويات الحفظ والمراجعة بسيرٍ فعّال.
            </p>
          </article>

          <article class="service-card" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-wrapper"><i class="fas fa-book-open" aria-hidden="true"></i></div>
            <h3>الإشراف المؤسسي والمسابقات</h3>
            <p>
              متابعة مركزية للأداء وتنظيم مسابقات تربوية لتعزيز التنافس والتحفيز.
            </p>
          </article>

          <article class="service-card" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-wrapper"><i class="fas fa-globe" aria-hidden="true"></i></div>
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
      <div class="container" data-aos="fade-up">
        <div class="header-icon">
          <i class="fa-solid fa-mosque" aria-hidden="true"></i>
          <h2 class="section-title">أوقات الصلاة</h2>
        </div>

        <div class="prayers-controls">
            <div class="search-box" role="search">
            <input type="text" placeholder="ابحث عن مدينة" aria-label="ابحث عن مدينة">
            <button aria-label="بحث"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            <a href="{{ route('prayer.pdf') }}" class="btn btn-outline pdf-btn" target="_blank">
                <i class="fas fa-file-pdf"></i> تحميل الإمساكية (PDF)
            </a>
        </div>

        <div class="main-grid">
          <div class="info-grid">
            <div class="current-time card card-1" data-aos="zoom-in" data-aos-delay="100">
              <i class="fa-regular fa-clock" aria-hidden="true"></i>
              <p>الوقت الحالي</p>
              <span id="nowTime">--:--:--</span>
            </div>
            <div class="next-prayer card card-2" data-aos="zoom-in" data-aos-delay="200">
              <p>الصلاة القادمة : <strong>...</strong></p>
              <p>الوقت المتبقي</p>
              <span id="countdown">--:--:--</span>
            </div>
          </div>
          <div class="prayer-times card card-3" data-aos="fade-left" data-aos-delay="300">
            <div class="date">
              <i class="fa-regular fa-calendar-alt fa-2x" aria-hidden="true"></i>
              <span>-- -- ----</span>
            </div>
            <div class="times">
              <div class="time-card">
                  <span class="label">الفجر</span>
                  <span class="time" id="p-fajr">--:--</span>
              </div>
              <div class="time-card">
                  <span class="label">الشروق</span>
                  <span class="time" id="p-sunrise">--:--</span>
              </div>
              <div class="time-card">
                  <span class="label">الظهر</span>
                  <span class="time" id="p-dhuhr">--:--</span>
              </div>
              <div class="time-card">
                  <span class="label">العصر</span>
                  <span class="time" id="p-asr">--:--</span>
              </div>
              <div class="time-card">
                  <span class="label">المغرب</span>
                  <span class="time" id="p-maghrib">--:--</span>
              </div>
              <div class="time-card">
                  <span class="label">العشاء</span>
                  <span class="time" id="p-isha">--:--</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- الطلاب المتميزون خلال الشهر -->
    <section id="top-students" class="top-students">
      <div class="ts-wrap" data-aos="fade-up">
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
            <article class="ts-card" data-tags="hifz attendance" data-score="96" data-rank="1" data-aos="zoom-in" data-aos-delay="100">
              <div class="ribbon">#1</div>
              <div class="ts-media">
                @php
                    $user    = $nomination->student ?? null;
                    $imgPath = $user?->profileImage?->path;
                    $src     = null;

                    if ($imgPath) {
                        if (Storage::disk('public')->exists($imgPath)) {
                            $src = Storage::url($imgPath);
                        }
                        elseif (file_exists(public_path('images/' . $imgPath))) {
                            $src = asset('images/' . rawurlencode($imgPath));
                        }
                        elseif (file_exists(public_path($imgPath))) {
                            $src = asset(rawurlencode($imgPath));
                        }
                    }

                    if (!$src) {
                        $name = $user?->name ?? 'Student';
                        $src  = 'https://ui-avatars.com/api/?background=random&name=' . urlencode($name);
                    }
                @endphp

                <img class="profile-image" src="{{ $src }}" alt="صورة {{ $user?->name ?? 'الطالب' }}" loading="lazy">
                <img title="انقر لعرض الصورة" class="profile-image" id="prevImg2" src="{{ $src }}" alt="">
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
      <div class="container">
        <h2 class="section-title stats-h" data-aos="fade-up">الإحصائيات</h2>

        <div class="stats-grid">
          <!-- الطلاب -->
          <article class="stat-box card-tilt" aria-label="عدد الطلاب" data-aos="flip-left" data-aos-delay="100">
            <div class="stat-inner">
              <span class="spark"></span>
              <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
              <p class="title">الطلاب</p>
              <p class="count" data-target="{{ $stats['students'] }}">+0</p>
            </div>
          </article>

          <!-- المعلمون -->
          <article class="stat-box card-tilt" aria-label="عدد المعلمين" data-aos="flip-left" data-aos-delay="200">
            <div class="stat-inner">
              <span class="spark"></span>
              <div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div>
              <p class="title">المعلمون</p>
              <p class="count" data-target="{{ $stats['teachers'] }}">+0</p>
            </div>
          </article>

          <!-- المراكز -->
          <article class="stat-box card-tilt" aria-label="عدد المراكز" data-aos="flip-left" data-aos-delay="300">
            <div class="stat-inner">
              <span class="spark"></span>
              <div class="stat-icon"><i class="fas fa-mosque"></i></div>
              <p class="title">المراكز</p>
              <p class="count" data-target="{{ $stats['centers'] }}">+0</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== News ===== -->
    <section id="news" class="news">
      <div class="container">
        <h2 class="section-title center" data-aos="fade-up">آخر الأخبار</h2>
        <p class="muted center" data-aos="fade-up" data-aos-delay="100">أحدث مقالاتنا وأخبارنا لعملائنا</p>

        <div class="news-grid">
          @isset($news)
            @foreach ($news as $ne)
              @php
                $img = $ne->cover_path ? asset('storage/'.$ne->cover_path) : asset('images/placeholder-news.jpg');
              @endphp
              <article class="news-card" data-aos="fade-up" data-aos-delay="{{ 100 * $loop->iteration }}">
                <div class="news-img-wrap">
                    <img src="{{ $img }}" alt="{{ $ne->title }}">
                </div>
                <div class="card-content">
                  <h3>{{ $ne->title }}</h3>
                  <div class="meta-bar">
                    <span class="dot"></span>
                    <span class="rule"></span>
                  </div>
                  <p>{{ \Illuminate\Support\Str::limit(strip_tags($ne->summary ?: $ne->body), 150) }}</p>
                </div>
                <div class="card-footer">
                  <span><i class="fas fa-user"></i> {{ $ne->author_id }}</span>
                  <a href="{{ route('front.news.show', $ne->slug) }}" class="btn-read">اقرأ المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
              </article>
            @endforeach
          @endisset
        </div>
      </div>
    </section>

    <!-- ===== Contact ===== -->
    <section id="contact" class="contact-section">
      <div class="container">
        <h2 class="section-title center" data-aos="fade-up">تواصل معنا</h2>
        <p class="subtitle center" data-aos="fade-up" data-aos-delay="100">نسعد بتواصلك معنا</p>

        <div class="contact-grid">
          <form class="contact-form" action="{{ route('contact.send') }}" method="post" novalidate data-aos="fade-left" data-aos-delay="200">
            @csrf
            <div class="form-group">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="الاسم" required aria-label="الاسم">
            </div>
            <div class="form-group">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني" required aria-label="البريد الإلكتروني">
            </div>
            <div class="form-group">
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="رقم الجوال" required aria-label="رقم الجوال">
            </div>
            <div class="form-group full-width">
                <textarea name="message" placeholder="نص رسالتك" required aria-label="نص الرسالة">{{ old('message') }}</textarea>
            </div>

            <!-- Honeypot -->
            <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

            <button type="submit" class="btn btn-primary full-width">إرسال الرسالة</button>
          </form>

          <aside class="contact-info card" data-aos="fade-right" data-aos-delay="200">
            <h3>كن على تواصل دائماً معنا</h3>
            <p>
              يمكنك التواصل معنا في أي وقت لأي استفسار أو طلب خدمة. نحن هنا لمساعدتك.
            </p>
            <ul class="contact-list">
              <li>
                  <div class="icon-box"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                  <span>غزة - فلسطين</span>
              </li>
              <li>
                  <div class="icon-box"><i class="fas fa-phone" aria-hidden="true"></i></div>
                  <span dir="ltr">+972 595 429 095</span>
              </li>
              <li>
                  <div class="icon-box"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                  <span>info@sabeel.com</span>
              </li>
            </ul>
          </aside>
        </div>

        <div class="circlee" aria-hidden="true"></div>
        <div class="circlee1" aria-hidden="true"></div>
      </div>
    </section>

  </main>

@endsection

@push('js')
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 50,
                delay: 50,
            });
        });
    </script>
@endpush


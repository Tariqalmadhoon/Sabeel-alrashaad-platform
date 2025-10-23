@extends('front.master')

@section('content')



<style>
  /* ===== Scoped styles للمودال فقط ===== */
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


  <main id="mainContent">
    <!-- ===== Hero ===== -->
    <section class="hero" id="hero">
      <div class="container hero-inner">
        <h3 class="subtitle">مرحباً بكم في سبيل الرشاد</h3>
        <h1 class="title">منصة لإدارة أنشطة تحفيظ <br> القرآن الكريم</h1>

        <div class="hero-buttons">
          <a href="#about" class="btn btn-primary vision-btn ">رؤيتنا</a>
          <a href="#about" class="btn btn-primary mission-btn">الرسالة</a>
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
{{-- ID: {{ $nomination->student?->id }} / Class: {{ get_class($nomination->student) }}
IMG path: {{ $nomination->student?->profileImage?->path }} --}}
    <article class="ts-card" data-tags="hifz attendance" data-score="96" data-rank="1">
      <div class="ribbon">#1</div>
      <div class="ts-media">
@php

    $user    = $nomination->student ?? null;
    $imgPath = $user?->profileImage?->path;   // النص اللي ظهر في الديباغ
    $src     = null;

    if ($imgPath) {
        // 1) لو الصورة مرفوعة على disk=public (الأكثر شيوعاً)
        if (Storage::disk('public')->exists($imgPath)) {
            // Storage::url سيُرجع /storage/<path> — المتصفح سيحوّل العربي/المسافات تلقائياً
            $src = Storage::url($imgPath);
        }
        // 2) لو أنت فعلاً تحفظها تحت public/images
        elseif (file_exists(public_path('images/' . $imgPath))) {
            // نرَمّز الاسم لأن فيه مسافات/عربي
            $src = asset('images/' . rawurlencode($imgPath));
        }
        // 3) لو الملف موجود مباشرةً تحت public بدون مجلد images
        elseif (file_exists(public_path($imgPath))) {
            $src = asset(rawurlencode($imgPath));
        }
    }

    // 4) بديل في حال لم نجد الملف فعلاً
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
  <div class="container reveal">
    <h2 class="section-title stats-h">الإحصائيات</h2>

    <div class="stats-grid">
      <!-- الطلاب -->
      <article class="stat-box card-tilt" aria-label="عدد الطلاب">
        <div class="stat-inner">
          <span class="spark"></span>
          <p class="title">الطلاب</p>
          <p class="count" data-target="{{ $stats['students'] }}">+0</p>
        </div>
      </article>

      <!-- المعلمون -->
      <article class="stat-box card-tilt" aria-label="عدد المعلمين">
        <div class="stat-inner">
          <span class="spark"></span>
          <p class="title">المعلمون</p>
          <p class="count" data-target="{{ $stats['teachers'] }}">+0</p>
        </div>
      </article>

      <!-- المراكز -->
      <article class="stat-box card-tilt" aria-label="عدد المراكز">
        <div class="stat-inner">
          <span class="spark"></span>
          <p class="title">المراكز</p>
          <p class="count" data-target="{{ $stats['centers'] }}">+0</p>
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
      @isset($news)
        @foreach ($news as $ne)
          @php
            $img = $ne->cover_path ? asset('storage/'.$ne->cover_path) : asset('images/placeholder-news.jpg');
          @endphp
          <article class="news-card">
            <img src="{{ $img }}" alt="{{ $ne->title }}">
            <div class="card-content">
              <h3>{{ $ne->title }}</h3>
              <div class="meta-bar">
                <span class="dot"></span>
                <span class="rule"></span>
              </div>
              <p>{{ \Illuminate\Support\Str::limit(strip_tags($ne->summary ?: $ne->body), 150) }}</p>
            </div>
            <div class="card-footer">
              <span>by: {{ $ne->author_id }}</span>
<a href="{{ route('front.news.show', $ne->slug) }}" class="btn-read">اقرأ المزيد</a>
            </div>
          </article>
        @endforeach
      @endisset
    </div>
  </div>
</section>

    <!-- ===== Contact ===== -->
  <section id="contact" class="contact-section">
  <div class="container reveal">
    <h2 class="section-title center">تواصل معنا</h2>
    <p class="subtitle center">نسعد بتواصلك معنا</p>

    <div class="contact-grid">
      <form class="contact-form" action="{{ route('contact.send') }}" method="post" novalidate>
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="الاسم" required aria-label="الاسم">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني" required aria-label="البريد الإلكتروني">
        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="رقم الجوال" required aria-label="رقم الجوال">
        <textarea name="message" placeholder="نص رسالتك" required aria-label="نص الرسالة">{{ old('message') }}</textarea>

        <!-- Honeypot (مخفي – لا يغيّر الشكل) -->
        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

        <button type="submit" class="btn btn-primary">إرسال</button>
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



@endsection


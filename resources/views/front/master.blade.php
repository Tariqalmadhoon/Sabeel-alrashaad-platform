<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Tajawal Font -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet" />

    <!-- Font Awesome (أيقونات) -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/all.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <!-- أسلوب المشروع -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}" />


    <title>سبيل الرشاد</title>
</head>


@stack('css')


<body>

    <!-- تخطي للمحتوى -->
    <a class="skip-link" href="#mainContent">تخطي إلى المحتوى</a>

    <!-- ===== Header / Navbar ===== -->
    <header class="site-header" role="banner">
        <nav class="navbar container" aria-label="القائمة الرئيسية">
            <div class="brand">
                <a href="{{ route('front.index2') }}" class="logo" aria-label="سبيل الرشاد">سبيل الرشاد</a>
            </div>

            <button class="toggle-btn" aria-expanded="false" aria-controls="navMenu" aria-label="فتح/إغلاق القائمة">
                <i class="fa fa-bars"></i>
            </button>

            {{-- قبل قائمة المينيو مباشرة --}}
            @php
                $homeRoute = Route::has('front.home')
                    ? 'front.home'
                    : (Route::has('front.index2')
                        ? 'front.index2'
                        : (Route::has('front.index')
                            ? 'front.index'
                            : null));
                $homeUrl = $homeRoute ? route($homeRoute) : url('/');
                $onHome = $homeRoute ? request()->routeIs($homeRoute) : request()->is('/');
            @endphp

            <ul id="navMenu" class="nav-list">
                <li><a href="{{ $onHome ? '#hero' : $homeUrl . '#hero' }}">الرئيسية</a></li>
                <li><a href="{{ $onHome ? '#about' : $homeUrl . '#about' }}">من نحن</a></li>
                <li><a href="{{ $onHome ? '#services' : $homeUrl . '#services' }}">الخدمات</a></li>
                <li><a href="{{ $onHome ? '#prayers' : $homeUrl . '#prayers' }}">أوقات الصلاة</a></li>
                <li><a href="{{ $onHome ? '#news' : $homeUrl . '#news' }}"> الاخبار</a></li>
                <li><a href="{{ $onHome ? '#top-students' : $homeUrl . '#top-students' }}">الطلاب المتميزون</a></li>
                <li><a href="{{ $onHome ? '#contact' : $homeUrl . '#contact' }}">تواصل معنا</a></li>
            </ul>


            <div class="auth-area">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">التسجيل</a>
                @else
                    <div class="dropdown user-dropdown" id="userDropdown">
                        <button class="user-btn" type="button" aria-haspopup="true" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=64&background=random"
                                alt="{{ auth()->user()->name }}" class="user-avatar">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>

                        <ul class="dropdown-menu" role="menu">
                            @auth
                                @php
                                    $profileRoute = match (auth()->user()->role ?? null) {
                                        'admin' => 'admin.profile',
                                        'supervisor' => 'supervisor.profile',
                                        'teacher' => 'teacher.profile',
                                        'student' => 'student.profile',
                                        default => 'profile.show', // غيّرها/احذفها لو مش مستخدمها
                                    };

                                    $profileDashboard = match (auth()->user()->role ?? null) {
                                        'admin' => 'admin.index',
                                        'supervisor' => 'supervisor.index',
                                        'teacher' => 'teacher.dashboard',
                                        'student' => 'student.dashboard',
                                        default => 'dashboard.show', // غيّرها/احذفها لو مش مستخدمها
                                    };
                                @endphp

                                <li>

                                    <a href="{{ route($profileDashboard) }}">
                                        <i class="fa fa-dashboard"></i> لوحة التحكم

                                    </a>
                                    <a href="{{ route($profileRoute) }}">
                                        <i class="fa fa-user"></i> الملف الشخصي

                                    </a>


                                </li>
                            @endauth <li class="divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="logout"><i class="fa fa-sign-out-alt"></i> تسجيل
                                        الخروج</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </nav>
    </header>
    @yield('content')

    <!-- ===== Footer ===== -->
    <footer class="footer">
        <div class="container footer-grid reveal">
            <div class="footer-about">
                <h3>كن جزءًا من رؤيتنا</h3>
                <p>نسعى لتقديم أفضل الخدمات التعليمية والتواصل الفعّال مع عملائنا الكرام.</p>
                <div class="social-icons">
                    <!-- داخل .social-icons -->
                    <a href="#" aria-label="WhatsApp" data-open-wa>
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>


            <!-- ===== WhatsApp Dialog (Vanilla, بدون Bootstrap) ===== -->
            <dialog id="whatsappDialog" class="wa-modal" dir="rtl" aria-labelledby="waTitle">
                <div class="wa-card">
                    <div class="wa-header">
                        <h3 id="waTitle">تواصل عبر واتساب</h3>
                        <button class="wa-close" aria-label="إغلاق" data-wa-close>&times;</button>
                    </div>

                    <div class="wa-body">
                        <!-- اختيارات القنوات -->
                        <div class="wa-tabs" role="tablist" aria-label="قنوات التواصل">
                            <button class="wa-tab is-active" id="btn-support" data-channel="support" role="tab"
                                aria-selected="true">
                                <i class="fa-solid fa-headset"></i> الدعم الفني
                            </button>
                            <button class="wa-tab" id="btn-inquiries" data-channel="inquiries" role="tab"
                                aria-selected="false">
                                <i class="fa-regular fa-circle-question"></i> الاستفسارات
                            </button>
                        </div>

                        <!-- QR -->
                        <div class="wa-qr-wrap">
                            <div id="qrContainer" class="wa-qr"></div>
                            <div class="wa-hint" id="selectedNumberHint"></div>
                        </div>

                        <!-- الأزرار -->
                        <div class="wa-actions">
                            <a id="openWhatsappBtn" href="#" target="_blank" class="wa-btn wa-btn-primary">
                                فتح واتساب الآن
                            </a>
                            <button id="copyNumberBtn" class="wa-btn wa-btn-outline">نسخ الرقم</button>
                        </div>
                    </div>
                </div>
            </dialog>
            <div id="waOverlay" class="wa-overlay" hidden></div>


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


    @stack('js')

    <!-- Scripts -->

    <script src="{{ asset('front/assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>




    <script>
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-wa]');
            if (trigger) {
                e.preventDefault();
                document.getElementById('whatsappDialog').showModal();
            }
        });
    </script>

    <script>
        // ===== بيانات التواصل (كما هي) =====
        const CONTACTS = {
            support: {
                label: "الدعم الفني",
                number: "+970599000111",
                defaultMsg: "مرحبًا، أحتاج مساعدة فنية بخصوص النظام."
            },
            inquiries: {
                label: "الاستفسارات",
                number: "+970597000222",
                defaultMsg: "مرحبًا، لدي استفسار عام حول الخدمات."
            }
        };

        // ===== عناصر DOM =====
        const dlg = document.getElementById('whatsappDialog');
        const overlay = document.getElementById('waOverlay');
        const btnSupport = document.getElementById('btn-support');
        const btnInquiries = document.getElementById('btn-inquiries');
        const qrContainer = document.getElementById('qrContainer');
        const openWhatsappBtn = document.getElementById('openWhatsappBtn');
        const copyNumberBtn = document.getElementById('copyNumberBtn');
        const selectedNumberHint = document.getElementById('selectedNumberHint');

        let currentChannel = 'support';
        let qr;

        // ===== Utils =====
        const onlyDigitsPlus = (n) => n.replace(/[^\d+]/g, '').replace(/\s+/g, '');
        const makeWaLink = (number, msg) => {
            const digits = onlyDigitsPlus(number).replace('+', '');
            const text = encodeURIComponent(msg || '');
            return `https://wa.me/${digits}${text ? `?text=${text}` : ''}`;
        };

        function renderQR(link) {
            qrContainer.innerHTML = '';
            // pop-in لمسة لطيفة
            qrContainer.classList.remove('pop-in');
            void qrContainer.offsetWidth; // reflow لإعادة تشغيل الأنميشن
            qr = new QRCode(qrContainer, {
                text: link,
                width: 220,
                height: 220,
                correctLevel: QRCode.CorrectLevel.M
            });
            qrContainer.classList.add('pop-in');
        }

        function setActiveChannel(key) {
            currentChannel = key;
            const {
                label,
                number,
                defaultMsg
            } = CONTACTS[key];
            const wa = makeWaLink(number, defaultMsg);

            btnSupport.classList.toggle('is-active', key === 'support');
            btnSupport.setAttribute('aria-selected', key === 'support');
            btnInquiries.classList.toggle('is-active', key === 'inquiries');
            btnInquiries.setAttribute('aria-selected', key === 'inquiries');

            renderQR(wa);
            openWhatsappBtn.href = wa;
            selectedNumberHint.textContent = `${label} — ${number}`;
        }

        // ===== فتح/إغلاق بانسيابية =====
        function openWA() {
            if (typeof dlg.showModal === 'function') {
                dlg.showModal();
            } else {
                // fallback قديم
                dlg.setAttribute('open', '');
            }
            overlay.hidden = false;
            requestAnimationFrame(() => {
                overlay.classList.add('is-visible');
                dlg.classList.add('is-open');
            });
            setActiveChannel('support');
        }

        function closeWA() {
            // شغّل أنميشن الخروج
            dlg.classList.add('is-closing');
            overlay.classList.remove('is-visible');

            const onDone = () => {
                dlg.classList.remove('is-open', 'is-closing');
                overlay.hidden = true;
                dlg.close?.(); // لو مدعوم
                dlg.removeEventListener('transitionend', onDone);
            };
            // انتظر انتقال .wa-card داخل المودال
            const card = dlg.querySelector('.wa-card');
            if (card) {
                card.addEventListener('transitionend', onDone, {
                    once: true
                });
            } else {
                // احتياط
                setTimeout(onDone, 280);
            }
        }

        // ===== ربط الأحداث =====
        // أي زر يحمل data-open-wa يفتح الحوار
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-wa]');
            if (trigger) {
                e.preventDefault();
                openWA();
            }
        });

        // زر الإغلاق داخل الهيدر
        document.querySelector('[data-wa-close]')?.addEventListener('click', closeWA);

        // إغلاق بالنقر على الغطاء
        overlay.addEventListener('click', closeWA);

        // Esc لإغلاق
        dlg.addEventListener('cancel', (e) => {
            e.preventDefault();
            closeWA();
        });

        btnSupport.addEventListener('click', () => setActiveChannel('support'));
        btnInquiries.addEventListener('click', () => setActiveChannel('inquiries'));

        copyNumberBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(CONTACTS[currentChannel].number);
                copyNumberBtn.textContent = 'تم نسخ الرقم ✓';
                setTimeout(() => (copyNumberBtn.textContent = 'نسخ الرقم'), 1400);
            } catch {
                alert('تعذّر النسخ تلقائيًا. انسخ الرقم من السطر أسفل QR.');
            }
        });

        // تهيئة أولية
        setActiveChannel('support');
    </script>

    <script>
        (() => {
            // ===== Config =====
            const API_URL = "{{ route('prayer.times') }}";
            const DEFAULT_CITY = "{{ env('PRAYER_DEFAULT_CITY', 'Gaza') }}";
            const DEFAULT_COUNTRY = "{{ env('PRAYER_DEFAULT_COUNTRY', 'Palestine') }}";
            const TZ = "{{ env('PRAYER_TIMEZONE', 'Asia/Gaza') }}"; // ثابت لعرض الوقت وحساب العدّ

            // ===== Utils =====
            const setText = (id, v) => {
                const el = document.getElementById(id);
                if (el) el.textContent = v ?? '--:--';
            };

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
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true,
                    timeZone: tz
                }).format(new Date());
                tick();
                setInterval(tick, 1000);
            }

            // الآن بالثواني منذ منتصف الليل في منطقة زمنية معينة
            function nowSecondsTZ(tz = TZ) {
                const s = new Intl.DateTimeFormat('en-GB', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: tz
                }).format(new Date()); // e.g. "23:05:59"
                const [H, M, S] = s.split(':').map(Number);
                return H * 3600 + M * 60 + S;
            }

            // "HH:MM" -> ثواني
            const toSeconds = (hhmm) => {
                if (!hhmm) return 0;
                const [H, M] = hhmm.split(':').map(Number);
                return H * 3600 + M * 60;
            };

            // حساب الصلاة القادمة (فقط: فجر/ظهر/عصر/مغرب/عشاء)
            const PRAYER_LABELS_AR = {
                fajr: 'الفجر',
                dhuhr: 'الظهر',
                asr: 'العصر',
                maghrib: 'المغرب',
                isha: 'العشاء'
            };

            function computeNextPrayerStrictTZ(timings, tz = TZ) {
                const schedule = [
                    ['fajr', timings.fajr],
                    ['dhuhr', timings.dhuhr],
                    ['asr', timings.asr],
                    ['maghrib', timings.maghrib],
                    ['isha', timings.isha],
                ].filter(([, v]) => !!v);

                const nowSec = nowSecondsTZ(tz);
                let bestName = null,
                    bestDeltaSec = 86401; // أكثر من 24 ساعة

                for (const [name, hhmm] of schedule) {
                    const tSec = toSeconds(hhmm);
                    let delta = tSec - nowSec;
                    if (delta <= 0) delta += 86400; // لفّ لليوم التالي (24 * 60 * 60)
                    if (delta < bestDeltaSec) {
                        bestDeltaSec = delta;
                        bestName = name;
                    }
                }
                return {
                    name: bestName,
                    deltaSec: bestDeltaSec
                };
            }

            const fmtDiffEN = (ms) => {
                const h = Math.floor(ms / 3600000);
                const m = Math.floor((ms % 3600000) / 60000);
                const s = Math.floor((ms % 60000) / 1000);
                return `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
            };

            function startCountdownStrict(timings, tz = TZ) {
                const labelEl = document.querySelector('.next-prayer p strong');
                const cdEl = document.getElementById('countdown');
                if (!labelEl || !cdEl) return;

                let {
                    name,
                    deltaSec
                } = computeNextPrayerStrictTZ(timings, tz);
                
                labelEl.textContent = PRAYER_LABELS_AR[name] || '';
                
                // الهدف هو الوقت الحالي + الفرق بالثواني
                let target = Date.now() + deltaSec * 1000; 

                const tick = () => {
                    const now = Date.now();
                    const diff = target - now;
                    
                    if (diff <= 0) {
                        // انتهى الوقت، نعيد الحساب للصلاة التالية
                         const next = computeNextPrayerStrictTZ(timings, tz);
                         name = next.name;
                         deltaSec = next.deltaSec;
                         
                         labelEl.textContent = PRAYER_LABELS_AR[name] || '';
                         target = Date.now() + deltaSec * 1000;
                         
                         // تحديث فوري لتجنب الوميض
                         cdEl.textContent = fmtDiffEN(target - Date.now());
                    } else {
                        cdEl.textContent = fmtDiffEN(diff);
                    }
                };
                
                tick();
                // نستخدم setInterval لكن نصحح الانحراف عبر حساب الفرق من target الثابت
                setInterval(tick, 1000);
            }

            // ===== تعبئة الصفحة =====
            function render(data) {
                const t = data?.timings || {};
                // عيّن بطاقات المواقيت (اعرضها 12h EN)
                setText('p-fajr', to12hEN(t.fajr));
                setText('p-sunrise', to12hEN(t.sunrise));
                setText('p-dhuhr', to12hEN(t.dhuhr));
                setText('p-asr', to12hEN(t.asr));
                setText('p-maghrib', to12hEN(t.maghrib));
                setText('p-isha', to12hEN(t.isha));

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
            const baseParams = {
                city: DEFAULT_CITY,
                country: DEFAULT_COUNTRY
            };
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    pos => callApi({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude
                    }).then(render).catch(() => callApi(baseParams).then(render)),
                    _ => callApi(baseParams).then(render), {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 600000
                    }
                );
            } else {
                callApi(baseParams).then(render);
            }
        })();
    </script>




</body>

</html>

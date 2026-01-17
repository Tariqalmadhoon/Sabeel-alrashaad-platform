// Navbar toggle (موبايل)
const toggleBtn = document.querySelector('.toggle-btn');
const navMenu = document.getElementById('navMenu');

if (toggleBtn && navMenu) {
  toggleBtn.addEventListener('click', () => {
    const isOpen = navMenu.classList.toggle('open');
    toggleBtn.setAttribute('aria-expanded', String(isOpen));
  });
}

// تحسين التركيز عند التنقل بالكيبورد
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && navMenu?.classList.contains('open')) {
    navMenu.classList.remove('open');
    toggleBtn?.setAttribute('aria-expanded', 'false');
    toggleBtn?.focus();
  }
});

// ساعة بسيطة للعرض (اختياري – يحافظ على الشكل)
const nowSpan = document.getElementById('nowTime');
function formatTime(d) {
  let h = d.getHours(), m = d.getMinutes(), s = d.getSeconds();
  const ampm = h >= 12 ? 'PM' : 'AM';
  h = h % 12 || 12;
  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')} ${ampm}`;
}
if (nowSpan) {
  setInterval(() => { nowSpan.textContent = formatTime(new Date()); }, 1000);
}

// Counter تجميلي للعدّ التنازلي (ثابت – يحافظ على الشكل)
// Prayer Times & Countdown Logic
const prayerSection = document.getElementById('prayers');
if (prayerSection) {
  const timeIds = {
    Fajr: 'p-fajr',
    Sunrise: 'p-sunrise',
    Dhuhr: 'p-dhuhr',
    Asr: 'p-asr',
    Maghrib: 'p-maghrib',
    Isha: 'p-isha'
  };

  async function fetchPrayerTimes() {
    try {
      // Get user coordinates if available, otherwise use defaults (handled by backend)
      // For now, we'll just call the endpoint and let it use defaults or IP based if implemented
      // You can add geolocation logic here if needed
      const res = await fetch('/prayer-times');
      const data = await res.json();

      if (data.timings) {
        updatePrayerUI(data.timings);
        startCountdown(data.timings);
        updateDate(data.date);
      }
    } catch (e) {
      console.error('Failed to fetch prayer times:', e);
    }
  }

  function updatePrayerUI(timings) {
    for (const [key, id] of Object.entries(timeIds)) {
      const el = document.getElementById(id);
      if (el) el.textContent = formatTime12(timings[key.toLowerCase()] || timings[key]);
    }
  }

  function updateDate(dateObj) {
    const dateEl = document.querySelector('.prayer-times .date span');
    if (dateEl && dateObj && dateObj.hijri) {
      dateEl.textContent = `${dateObj.hijri.day} ${dateObj.hijri.month.ar} ${dateObj.hijri.year}`;
    }
  }

  function formatTime12(time24) {
    if (!time24) return '--:--';
    let [h, m] = time24.split(':').map(Number);
    const suffix = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return `${h}:${String(m).padStart(2, '0')} ${suffix}`;
  }

  function startCountdown(timings) {
    const countdownSpan = document.getElementById('countdown');
    const nextPrayerNameEl = document.querySelector('.next-prayer strong');

    if (!countdownSpan) return;

    function update() {
      const now = new Date();
      const timeNowStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

      let nextPrayer = null;
      let minDiff = Infinity;

      // Convert timings to Date objects for today
      const prayerDates = [];
      const prayerNames = {
        fajr: 'الفجر',
        sunrise: 'الشروق',
        dhuhr: 'الظهر',
        asr: 'العصر',
        maghrib: 'المغرب',
        isha: 'العشاء'
      };

      for (const key in prayerNames) {
        const time = timings[key]; // HH:MM
        if (!time) continue;

        const [h, m] = time.split(':').map(Number);
        const pDate = new Date();
        pDate.setHours(h, m, 0, 0);

        if (pDate < now) {
          // Prayer passed, maybe next is tomorrow?
          // We'll handle "tomorrow Fajr" after checking all today's prayers
        } else {
          const diff = pDate - now;
          if (diff < minDiff) {
            minDiff = diff;
            nextPrayer = { key, name: prayerNames[key], date: pDate };
          }
        }
      }

      // If no prayer left today, next is Fajr tomorrow
      if (!nextPrayer) {
        const time = timings['fajr'];
        const [h, m] = time.split(':').map(Number);
        const pDate = new Date();
        pDate.setDate(pDate.getDate() + 1);
        pDate.setHours(h, m, 0, 0);
        nextPrayer = { key: 'fajr', name: prayerNames['fajr'], date: pDate };
      }

      if (nextPrayerNameEl) nextPrayerNameEl.textContent = nextPrayer.name;

      const diff = nextPrayer.date - now;
      if (diff <= 0) {
        // Should not happen often if logic is correct, but just in case
        countdownSpan.textContent = "00:00:00";
        return;
      }

      const h = Math.floor(diff / (1000 * 60 * 60));
      const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
      const s = Math.floor((diff % (1000 * 60)) / 1000);

      countdownSpan.textContent = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    update();
    setInterval(update, 1000);
  }

  fetchPrayerTimes();
}







/**stat */


// ==== Stats: Animated Counter on View ====
(function () {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const counters = document.querySelectorAll('.stats-section .count');

  if (!counters.length) return;

  const animateCount = (el) => {
    const target = parseInt(el.getAttribute('data-target') || '0', 10);
    if (isNaN(target)) return;

    // لو كان تقليل الحركة مفعّل: اعرض الرقم فوراً
    if (prefersReduced) { el.textContent = `+${target}`; return; }

    const duration = 1200; // ms
    const start = performance.now();
    const from = 0;

    const step = (now) => {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3); // easeOutCubic
      const current = Math.round(from + (target - from) * eased);
      el.textContent = `+${current}`;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  // Observer: يشغّل العداد عند الدخول في الرؤية
  const io = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCount(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.35 });

  counters.forEach(c => io.observe(c));
})();

//التحريك البطاقات عند الضغط على الأزرار
document.querySelector('.vision-btn').addEventListener('click', function (e) {
  e.preventDefault();
  const target = document.querySelector('#visionCard');
  target.scrollIntoView({ behavior: 'smooth', block: 'center' });

  target.classList.add('pop');
  setTimeout(() => target.classList.remove('pop'), 700);
});

document.querySelector('.mission-btn').addEventListener('click', function (e) {
  e.preventDefault();
  const target = document.querySelector('#missionCard');
  target.scrollIntoView({ behavior: 'smooth', block: 'center' });

  target.classList.add('pop');
  setTimeout(() => target.classList.remove('pop'), 700);
});

//سكرول انيميشن
const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
      // لو بدك يظهر مرة واحدة فقط
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.2 }); // يبدأ الأنيميشن لما 20% من العنصر يدخل الشاشة

reveals.forEach(el => observer.observe(el));

// نهاية سكرول انيميشن




/**nav uth user */
(function () {
  const dd = document.getElementById('userDropdown');
  if (!dd) return;

  const btn = dd.querySelector('.user-btn');
  const menu = dd.querySelector('.dropdown-menu');

  function toggle(open) {
    dd.classList[open ? 'add' : 'remove']('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  btn.addEventListener('click', (e) => {
    e.preventDefault();
    toggle(!dd.classList.contains('open'));
  });

  document.addEventListener('click', (e) => {
    if (!dd.contains(e.target)) toggle(false);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') toggle(false);
  });
})();


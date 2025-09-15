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
  return `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')} ${ampm}`;
}
if (nowSpan) {
  setInterval(() => { nowSpan.textContent = formatTime(new Date()); }, 1000);
}

// Counter تجميلي للعدّ التنازلي (ثابت – يحافظ على الشكل)
const countdownSpan = document.getElementById('countdown');
if (countdownSpan) {
  let total = 2*60*60 + 3*60 + 57; // 02:03:57
  setInterval(() => {
    if (total <= 0) return;
    total--;
    const h = Math.floor(total/3600);
    const m = Math.floor((total%3600)/60);
    const s = total%60;
    countdownSpan.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
  }, 1000);
}







/**stat */


// ==== Stats: Animated Counter on View ====
(function(){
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
document.querySelector('.vision-btn').addEventListener('click', function(e){
  e.preventDefault();
  const target = document.querySelector('#visionCard');
  target.scrollIntoView({ behavior: 'smooth', block: 'center' });

  target.classList.add('pop');
  setTimeout(() => target.classList.remove('pop'), 700);
});

document.querySelector('.mission-btn').addEventListener('click', function(e){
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
  (function(){
    const dd = document.getElementById('userDropdown');
    if(!dd) return;

    const btn  = dd.querySelector('.user-btn');
    const menu = dd.querySelector('.dropdown-menu');

    function toggle(open){
      dd.classList[open ? 'add' : 'remove']('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    btn.addEventListener('click', (e) => {
      e.preventDefault();
      toggle(!dd.classList.contains('open'));
    });

    document.addEventListener('click', (e) => {
      if(!dd.contains(e.target)) toggle(false);
    });

    document.addEventListener('keydown', (e) => {
      if(e.key === 'Escape') toggle(false);
    });
  })();


import './bootstrap';

import axios from 'axios';

const chName = window.App?.userId ? `user.${window.App.userId}` : null; // أو App.Models.User.{id}
const notifMenu  = document.getElementById('notifMenu');
const notifBadge = document.querySelector('#notifDropdown .notification-badge');

// دالة تحديث رقم الشارة
function setBadge(n) {
  if (!notifBadge) return;
  notifBadge.textContent = String(Math.max(0, n));
  if (n <= 0) notifBadge.remove(); // لو تحب إبقاءها صفر، علّق هذا السطر
}

// نقص 1 من الشارة
function decBadge() {
  if (!notifBadge) return;
  const n = Math.max(0, parseInt(notifBadge.textContent || '0', 10) - 1);
  setBadge(n);
}

// علِّم عنصر واحد كمقروء في الواجهة
function markItemReadInDOM(li) {
  li.setAttribute('data-read', '1');
  const a = li.querySelector('a[data-action="open-notif"]');
  if (a) a.classList.remove('fw-semibold');
  const newBadge = li.querySelector('.badge');
  if (newBadge) newBadge.remove();
}

// استماع للنقر على عنصر إشعار: نعلّمه مقروء عبر Ajax
if (notifMenu) {
  notifMenu.addEventListener('click', async (e) => {
    const a = e.target.closest('a[data-action="open-notif"]');
    if (!a) return;
    e.preventDefault();

    const li = a.closest('li[data-notif-id]');
    if (!li) return;
    if (li.getAttribute('data-read') === '1') {
      // مقروء مسبقًا: افتح صفحة التفاصيل لو عندك رابط
      return;
    }

    const id = li.getAttribute('data-notif-id');
    try {
      const { data } = await axios.post(`/notifications/${id}/read`, {}, {
        headers: { 'Accept': 'application/json' }
      });
      if (data?.ok) {
        markItemReadInDOM(li);
        setBadge(data.unread); // استعمل القيمة من السيرفر (أدق)
      } else {
        // fallback
        markItemReadInDOM(li);
        decBadge();
      }
    } catch (err) {
      console.error('mark read failed', err);
    }
  });
}

// "تحديد الكل كمقروء"
const markAllForm = document.getElementById('markAllReadForm');
if (markAllForm) {
  markAllForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    try {
      const { data } = await axios.post(form.action, {}, { headers: { 'Accept': 'application/json' } });
      // حدث الواجهة: كل العناصر تصبح مقروءة
      notifMenu.querySelectorAll('li[data-notif-id]').forEach(li => markItemReadInDOM(li));
      setBadge(0);
    } catch (err) {
      console.error('mark all read failed', err);
      form.submit(); // فل باك إرسال عادي
    }
  });
}

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

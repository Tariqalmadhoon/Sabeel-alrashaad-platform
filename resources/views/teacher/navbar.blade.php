    <style>

            /*chat*/



            .chat-indicator {
                position: absolute;
                top: 10px;
                right: 4px;
                /* بدّل left/right حسب مكان الأيقونة و RTL */
                width: 12px;
                height: 12px;
                border-radius: 999px;
                background: var(--teacher-green, #059669);
                box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.7);
                animation: chatPulse 1.8s ease-out infinite, chatGlow 2.2s ease-in-out infinite;
            }

            @keyframes chatPulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(5, 150, 105, .55)
                }

                70% {
                    box-shadow: 0 0 0 10px rgba(5, 150, 105, 0)
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(5, 150, 105, 0)
                }
            }

            @keyframes chatGlow {

                0%,
                100% {
                    filter: drop-shadow(0 0 0 rgba(5, 150, 105, 0))
                }

                50% {
                    filter: drop-shadow(0 0 6px rgba(5, 150, 105, .8))
                }
            }



    #notificationsMenu a.notif-unread{background:#f8f9fc;color:#111;font-weight:700}
    #notificationsMenu a.notif-unread:hover{background:#eef2f7}
    #notificationsMenu a.notif-read{background:transparent;color:#555;font-weight:400}
    #notificationsMenu a.notif-read:hover{background:#f1f3f5}




    </style>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

        <div class="container-fluid">

            <!-- Sidebar Toggle Button for Mobile -->
            <button class="btn btn-link me-3 d-lg-none">
                <i  id="sidebarToggle" class="fas fa-bars fa-lg" style="color: var(--teacher-green, #059669);"></i>

            </button>

            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold" style="color: var(--teacher-green, #059669);" href="{{ route('teacher.dashboard') }}">
                <i class="fas fa-chalkboard-teacher me-2"></i>
                <span class="d-none d-md-inline">لوحة تحكم المعلم</span>

            </a>



            <div class="center-info" style="color: #fff; background: var(--teacher-green-gradient, linear-gradient(135deg, #059669 0%, #10b981 55%, #34d399 100%)); padding:5px 12px; border-radius:8px; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);">
                {{ Auth::user()->group->center->name ?? 'غير مرتبط بمركز' }}
            </div>

            <!-- Right Side Navbar -->
            <div class="d-flex align-items-center">


                <!-- Notifications Dropdown -->
                <div class="dropdown me-3">

                <!-- ضع هذا القسم داخل الـ navbar أو في المكان المناسب -->
    <div class="icon-actions d-flex align-items-center gap-2 flex-nowrap">
        <!-- Chat -->
        <a class="nav-link position-relative p-2" href="{{ route('teacher.chat.index') }}">
        <img src="{{ asset('assets/icon/chat.png') }}" alt="site icon" width="26">
            @if (($chat_unread ?? 0) > 0)
                {{-- <span class="notification-badge">{{ $chat_unread }}</span> --}}
                    <span id="chatIndicator" class="chat-indicator" aria-label="رسائل جديدة"
                                            title="رسائل جديدة"></span>
            @endif
        </a>
    @php
    $unread   = $unreadTeacher ?? 0;
    $notifList = ($teacherNotifList ?? collect())->take(5);
    @endphp

    <!-- Notifications -->
    <div class="dropdown">
    <a class="nav-link position-relative p-2" href="#" role="button" id="notificationsDropdown"
        data-bs-toggle="dropdown" aria-expanded="false">
        <img src="{{ asset('assets/icon/bell-2.png') }}" alt="bell" width="26">

        <span class="notification-badge badge badge-danger badge-counter"
            data-count="{{ $unread }}"
            style="{{ $unread ? '' : 'display:none' }}">
        {{ $unread > 99 ? '99+' : $unread }}
        </span>
    </a>

    <ul id="notificationsMenu" class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" style="min-width:22rem">
        <li><h6 class="dropdown-header">الإشعارات</h6></li>

        @forelse($notifList as $n)
        <li>
            <a class="dropdown-item d-flex align-items-center {{ $n->read ? 'notif-read' : 'notif-unread' }}"
            href="{{ $n->url ?? '#' }}"
            data-notif-id="{{ $n->id }}"
            data-read="{{ $n->read ? '1' : '0' }}"
            data-url="{{ route('teacher.notifications.read', $n) }}">
            <div class="me-3">
                <div class="icon-circle {{ $n->type === 'featured_nomination_published' ? 'bg-success' : 'bg-primary' }}">
                <i class="fas {{ $n->type === 'featured_nomination_published' ? 'fa-star' : 'fa-bell' }} text-white"></i>
                </div>
            </div>
            <div>
                <div class="small text-gray-500">{{ optional($n->created_at)->toDateTimeString() }}</div>
                <span class="fw-bold">{{ $n->message ?? ($n->title ?? 'إشعار جديد') }}</span>
            </div>
            </a>
        </li>
        @empty
        <li><div class="px-3 py-2 text-muted small">لا توجد إشعارات بعد.</div></li>
        @endforelse

        <li><hr class="dropdown-divider"></li>
    </ul>
    </div>



    </div>


                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="notificationsDropdown">







                        <li>
                            <h6 class="dropdown-header text-center border-bottom pb-2">
                                الإشعارات
                            </h6>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2" href="#">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <div class="small">تم تسجيل حضور الطالب أحمد</div>
                                    <span class="text-muted small">منذ ساعة</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-center text-success" href="#">
                                عرض جميع الإشعارات
                            </a>
                        </li>



                    </ul>




                </div>



                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @php
                            if ($teacher->image) {
                                $src = asset('images/' . $teacher->image->path);
                            } else {
                                $src = 'https://ui-avatars.com/api/?background=random&name=' . $teacher->name;
                            }
                        @endphp

                        <img src="{{ $src }}" class="profile-img me-2" alt="صورة الملف الشخصي">
                        {{-- <span class="d-none d-md-inline fw-bold">{{ $userName }}</span> --}}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="profileDropdown">
                        <li>
                            <h6 class="dropdown-header text-center border-bottom pb-2">
                                الحساب
                            </h6>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('teacher.profile', Auth::user()->id) }}">
                                <i class="fas fa-user-edit me-2 text-success"></i>
                                الملف الشخصي
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2 text-success"></i>
                                الإعدادات
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2 text-danger"></i>
                                    تسجيل الخروج
                                </button>
                            </form>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </nav>

<script>
(function () {
  if (window.__teacherNavbarInited) return; window.__teacherNavbarInited = true;

  const CSRF  = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const menu  = document.getElementById('notificationsMenu');
  const badge = document.querySelector('#notificationsDropdown .notification-badge');
  const MAX   = 5;

  function setBadge(n){
    if (!badge) return;
    n = Math.max(0, parseInt(n||0,10));
    badge.dataset.count = String(n);
    if (n === 0){ badge.style.display='none'; badge.textContent=''; }
    else { badge.style.display='inline-block'; badge.textContent = (n>99)?'99+':String(n); }
  }
  function getBadge(){
    if (!badge) return 0;
    const raw = badge.dataset.count || badge.textContent || '0';
    return parseInt(String(raw).replace(/\D/g,''),10) || 0;
  }
  function markDomRead(a){
    a.dataset.read = '1';
    a.classList.remove('notif-unread','fw-bold');
    a.classList.add('notif-read');
  }
  function renderNotif(p){
    if (!menu) return;
    const id      = p.id || p.notification_id || Date.now();
    const readUrl = p.read_url || ("{{ url(LaravelLocalization::getCurrentLocale().'/teacher/notifications') }}/"+id+"/read");
    const url     = p.url || '#';
    const type    = p.type || 'notification';
    const created = p.created_at || new Date().toLocaleString();
    const message = p.message || p.title || 'إشعار جديد';

    const li = document.createElement('li');
    li.innerHTML = `
      <a class="dropdown-item d-flex align-items-center notif-unread"
         href="${url}"
         data-notif-id="${id}"
         data-read="0"
         data-url="${readUrl}">
        <div class="me-3">
          <div class="icon-circle ${type==='featured_nomination_published'?'bg-success':'bg-primary'}">
            <i class="fas ${type==='featured_nomination_published'?'fa-star':'fa-bell'} text-white"></i>
          </div>
        </div>
        <div>
          <div class="small text-gray-500">${created}</div>
          <span class="fw-bold">${message}</span>
        </div>
      </a>`;
    const headerLi = menu.querySelector('.dropdown-header')?.parentElement;
    (headerLi || menu).insertAdjacentElement('afterend', li);

    const items = menu.querySelectorAll('a.dropdown-item');
    for (let i = MAX; i < items.length; i++) items[i].closest('li')?.remove();

    if (typeof p.unread_count !== 'undefined') setBadge(p.unread_count);
    else setBadge(getBadge()+1);
  }

  // حالة البادج الابتدائية من الـBlade
  setBadge(getBadge());

  // علامة مقروء لعنصر واحد
  menu?.addEventListener('click', async (ev) => {
    const a = ev.target.closest('a.dropdown-item[data-notif-id]');
    if (!a || a.dataset.read === '1') return;
    ev.preventDefault();
    try{
      const r = await fetch(a.dataset.url, {
        method : 'POST',
        headers: { 'Content-Type':'application/json','X-CSRF-TOKEN': CSRF,'Accept':'application/json' },
        credentials:'same-origin',
        body   : JSON.stringify({})
      });
      if (!r.ok) return;
      const data = await r.json().catch(()=>({}));
      markDomRead(a);
      if (typeof data.unread !== 'undefined') setBadge(data.unread);
    }catch(e){}
  });



  // realtime: استخدم Echo من الـmaster فقط (لا تعيد تهيئته هنا)
  const USER_ID = {{ auth()->id() ?? 'null' }};
  if (USER_ID && window.Echo){
    window.Echo.private(`user.${USER_ID}`)
      .listen('.notification.created', (e) => {
        if (getBadge() === 0) setBadge(0);
        renderNotif(e);
      });
  }
})();
</script>

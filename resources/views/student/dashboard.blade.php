@extends('student.master')

@section('title', 'لوحة التحكم')

@section('content')

@php
    $me = Auth::user();

    // جيب كل محادثات المستخدم من جدول conversation_participants
    $conversationIds = \App\Models\ConversationParticipant::where('user_id', $me->id)
        ->pluck('conversation_id')
        ->values(); // [1,5,9...]
@endphp

{{-- حيّز للتنبيهات الفورية (توست/بطاقات) --}}
<div id="realtimeAlerts" class="mt-4"></div>

{{-- حاوية Toasts (Bootstrap) --}}
<div id="toastArea" class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index:1080"></div>

{{-- ترويسة ترحيبية --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="p-4 bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <h1 class="h3 mb-1">مرحبًا بك، {{ $me->name }}!</h1>
                <p class="text-muted mb-0">هذا ملخص سريع لتقدمك في الحفظ.</p>
            </div>

            @php
                $groups = $student->groupsAsStudent ?? collect();
                $centers = $groups->pluck('center.name')->filter()->unique(); // أسماء المراكز بدون تكرار
                $groupNames = $groups->pluck('name'); // أسماء المجموعات
            @endphp

            <div class="center-info">
                @if ($groups->isNotEmpty())
                    <div><strong>المركز:</strong> {{ $centers->join('، ') }}</div>
                    <div><strong>المجموعة:</strong> {{ $groupNames->join('، ') }}</div>
                @else
                    غير مرتبط بمركز/مجموعة
                @endif
            </div>

            <button class="btn btn-outline-success d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#messagesOffcanvas">
                <i class="fa-solid fa-envelope-open-text me-1"></i> الرسائل
                @if (isset($unreadMessagesCount) && $unreadMessagesCount > 0)
                    <span class="badge bg-danger">{{ $unreadMessagesCount }}</span>
                @endif
            </button>
        </div>
    </div>
</div>

{{-- بطاقات الإحصائيات --}}
<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="dashboard-card p-3 shadow-sm rounded-3 position-relative">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-book-open me-2"></i> تقدّم الحفظ</h5>
                <span class="small text-muted">
                    {{ $progress['completed'] }} / {{ $progress['totalJuz'] }} جزءًا
                    <span class="text-muted">(تقديري)</span>
                </span>
            </div>

            <div class="d-flex align-items-center gap-3 mt-3">
                <div class="progress-ring" style="--pct: {{ $progress['pct'] }};">
                    <div class="progress-ring__label">
                        <div class="fw-bold fs-4">{{ $progress['pct'] }}%</div>
                        <div class="small text-muted">من القرآن</div>
                    </div>
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between small">
                        <span>آيات محفوظة (فريدة)</span>
                        <span class="fw-bold">{{ number_format($progress['uniqueVerses']) }}</span>
                    </div>
                    <div class="progress my-2" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $progress['pct'] }}%;"
                            aria-valuenow="{{ $progress['pct'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span>المتبقّي للأجزاء</span>
                        <span class="fw-bold">{{ $progress['remaining'] }} جزءًا</span>
                    </div>
                </div>
            </div>

            <div class="juz-grid mt-3">
                @for ($i = 1; $i <= $progress['totalJuz']; $i++)
                    <span class="juz-cell {{ $i <= $progress['completed'] ? 'done' : '' }}"
                        title="الجزء {{ $i }}"></span>
                @endfor
            </div>

            <small class="d-block mt-3 text">
                ما شاء الله! استمر—تبقّى تقريبًا {{ $progress['remaining'] }} جزءًا لتختم بإذن الله.
            </small>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="dashboard-card animate__animated animate__fadeIn animate__delay-1s">
            <h5 class="card-title"><i class="fas fa-bookmark me-2"></i> آخر ما سمعته</h5>
            @if (!empty($memorization))
                <p class="fs-5 fw-bold mt-3">
                    سورة {{ $memorization->surah ?? '—' }}،
                    الآيات {{ $memorization->from_verse ?? '—' }} - {{ $memorization->to_verse ?? '—' }}
                </p>

                @if ($progress['lastAt'])
                    <div class="text-muted mt-1">{{ $progress['lastAt']->diffForHumans() }}</div>
                @endif
                <small>
                    تم التسمّع بواسطة المعلم:
                    {{ optional(optional($memorization)->teacher)->name ?? 'غير معروف' }}
                </small>
            @else
                <p class="text-muted mb-0 mt-2">لا يوجد حفظ مسجّل بعد</p>
            @endif
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="dashboard-card animate__animated animate__fadeIn animate__delay-2s">
            <h5 class="card-title"><i class="fas fa-medal me-2"></i> آخر تقييم</h5>
            <p class="fs-4 fw-bold mt-3">{{ $memorization->evaluation_label ?? '—' }}</p>
            <small>التقييم الأخير كان في
                {{ optional($memorization)->created_at ? $memorization->created_at->format('Y-m-d H:i') : '—' }}</small>
        </div>
    </div>
</div>

{{-- المهام القادمة + الرسائل --}}
<div class="row mt-4 g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <h5 class="mb-0">المهام القادمة</h5>
                <a href="#" class="btn btn-sm btn-outline-secondary">عرض الكل</a>
            </div>
            <div class="card-body">
                @php
                    // أقرب جلسة قادمة
                    $latestSession = $sessions
                        ->where('start_time', '>=', now())
                        ->sortBy('start_time')
                        ->first();

                    // لو ما في قادمة، رجّع آخر جلسة ماضية
                    if (!$latestSession) {
                        $latestSession = $sessions->sortByDesc('start_time')->first();
                    }
                @endphp

                @if($latestSession)
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">
                                    {{ $latestSession->title ?? 'جلسة حفظ' }}
                                </div>
                                <div class="small text-muted mt-1">
                                    @if($latestSession->start_time)
                                        تبدأ: {{ \Carbon\Carbon::parse($latestSession->start_time)->format('Y-m-d H:i') }}
                                    @endif
                                    @if(!empty($latestSession->end_time))
                                        &nbsp;|&nbsp; تنتهي: {{ \Carbon\Carbon::parse($latestSession->end_time)->format('H:i') }}
                                    @endif
                                    @if($latestSession->teacher?->name)
                                        &nbsp;|&nbsp; المعلّم: {{ $latestSession->teacher->name }}
                                    @endif
                                </div>
                            </div>
                            <a class="btn btn-success btn-sm" href="{{ $latestSession->join_url }}" target="_blank" rel="noopener">
                                انضم للجلسة
                            </a>
                        </div>
                    </div>
                @else
                    <div class="alert alert-light text-muted border">
                        لا توجد جلسات متاحة حاليًا من معلّميك.
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- مساحة قابلة للتوسيع لودجات أخرى --}}
    <div class="col-lg-6">
        {{-- ضع هنا ودجت رسائل أو أي محتوى إضافي لاحقاً --}}
    </div>
</div>

<script>
  window.CONVERSATION_IDS = @json($conversationIds);

  console.log('CONVERSATION_IDS =', window.CONVERSATION_IDS);

  if (window.Echo && Array.isArray(window.CONVERSATION_IDS) && window.CONVERSATION_IDS.length) {
    window.CONVERSATION_IDS.forEach((id) => {
      const ch = `conversation.${id}`;
      console.log('🔐 subscribing to', ch);

      window.Echo.private(ch)
        .subscribed(() => console.log('✅ subscribed to', ch))
        .error((e) => console.error('❌ channel auth error:', ch, e))
        .listen('.DrillCreated', (e) => {
          console.log('📢 DrillCreated arrived on', ch, e);

          // Toast
          const area = document.getElementById('toastArea') || (() => {
            const d = document.createElement('div');
            d.id = 'toastArea';
            d.className = 'toast-container position-fixed bottom-0 start-0 p-3';
            d.style.zIndex = 1080;
            document.body.appendChild(d);
            return d;
          })();

          area.insertAdjacentHTML('afterbegin', `
            <div class="toast text-bg-success mb-2" role="alert">
              <div class="toast-body">
                تمرين جديد: <strong>${e.title}</strong> — المدة ${e.duration} ثانية
                <div class="mt-1">
                  <a href="${e.url || '#'}" class="link-light text-decoration-underline">افتح التمرين</a>
                </div>
              </div>
            </div>
          `);
          if (window.bootstrap) new bootstrap.Toast(area.firstElementChild, { delay: 5000 }).show();

          // (اختياري) عدّاد الجرس
          const badge = document.querySelector('#notifDropdown .notification-badge');
          if (badge) badge.textContent = (parseInt(badge.textContent || '0', 10) + 1);
        });
    });
  } else {
    console.warn('لا توجد محادثات للطالب أو Echo غير مهيّأ.');
  }
</script>


@endsection

@extends('student.master')

@section('title', 'لوحة التحكم')

@section('content')
    {{-- ترويسة ترحيبية --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="p-4 bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h3 mb-1">مرحبًا بك، {{ Auth::user()->name }}!</h1>
                    <p class="text-muted mb-0">هذا ملخص سريع لتقدمك في الحفظ.</p>
                </div>
                <button class="btn btn-outline-success d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#messagesOffcanvas">
                    <i class="fa-solid fa-envelope-open-text me-1"></i> الرسائل
                    @if(isset($unreadMessagesCount) && $unreadMessagesCount > 0)
                        <span class="badge bg-danger">{{ $unreadMessagesCount }}</span>
                    @endif
                </button>
            </div>
        </div>
    </div>

    {{-- بطاقات الإحصائيات --}}
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card animate__animated animate__fadeIn">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0"><i class="fas fa-book-open me-2"></i> تقدم الحفظ</h5>
                    <span class="small opacity-75">{{ $completedJuz ?? 15 }} / {{ $totalJuz ?? 30 }} جزءًا</span>
                </div>
                @php
                    $pct = isset($completedJuz,$totalJuz) && $totalJuz > 0 ? round(($completedJuz/$totalJuz)*100) : 50;
                @endphp
                <p class="fs-4 fw-bold mt-3">{{ $pct }}%</p>
                <div class="progress-bar-container">
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%;" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <small class="d-block mt-2">ما شاء الله! استمر.</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card animate__animated animate__fadeIn animate__delay-1s">
                <h5 class="card-title"><i class="fas fa-bookmark me-2"></i> آخر سورة تم حفظها</h5>
                @if(!empty($memorization))
                    <p class="fs-5 fw-bold mt-3">
                        سورة {{ $memorization->surah ?? '—' }}،
                        الآيات {{ $memorization->from_verse ?? '—' }} - {{ $memorization->to_verse ?? '—' }}
                    </p>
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
                <small>التقييم الأخير كان في {{ optional($memorization)->created_at ? $memorization->created_at->format('Y-m-d H:i') : '—' }}</small>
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
                    <ul class="list-group list-group-flush">
                        @forelse(($upcomingTasks ?? []) as $task)
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                <div>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($task->due_at)->format('Y-m-d H:i') }}
                                    </small>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">لا توجد مهام حالية.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">الرسائل</h5>
                    <div>
                        <a href="#" class="btn btn-sm btn-outline-secondary me-2">صندوق الوارد</a>
                        <button class="btn btn-sm btn-success" data-bs-toggle="offcanvas" data-bs-target="#messagesOffcanvas">
                            <i class="fa-solid fa-envelope-open-text me-1"></i> فتح اللوحة
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @include('student.partials.messages-list')
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- resources/views/admin/settings/index.blade.php --}}
@extends('admin.master')

@section('title', 'الإعدادات')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">الإعدادات العامة</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- فورم واحد فقط لكل التبويبات --}}
    <form action="{{ route('admin.admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <ul class="nav nav-tabs" id="settingsTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab" style="color: black">عام</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="centers-tab" data-toggle="tab" href="#centers" role="tab" style="color: black">المراكز</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="meetings-tab" data-toggle="tab" href="#meetings" role="tab" style="color: black">الاجتماعات</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="signup-tab" data-toggle="tab" href="#signup" role="tab" style="color: black">التسجيل</a>
            </li>
        </ul>

        <div class="tab-content mt-4" id="settingsTabContent">
            {{-- عام --}}
            <div class="tab-pane fade show active" id="general" role="tabpanel">
                <div class="form-group">
                    <label>اسم المنصة</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label>الشعار</label><br>
                    @if(!empty($settings['site_logo']))
                        <img src="{{ asset('storage/'.$settings['site_logo']) }}" alt="logo" height="42" class="mb-2 d-block">
                    @endif
                    <input type="file" name="site_logo" class="form-control-file">
                </div>

                <div class="form-group">
                    <label>اللغة الافتراضية</label>
                    <select name="default_lang" class="form-control">
                        <option value="ar" {{ ($settings['default_lang'] ?? '') == 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="en" {{ ($settings['default_lang'] ?? '') == 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </div>
            </div>

            {{-- المراكز --}}
            <div class="tab-pane fade" id="centers" role="tabpanel">
                <div class="form-group">
                    <label>الحد الأقصى للطلاب/المجموعة</label>
                    <input type="number" name="max_students_group" class="form-control" value="{{ $settings['max_students_group'] ?? '' }}">
                </div>
            </div>

            {{-- الاجتماعات --}}
            <div class="tab-pane fade" id="meetings" role="tabpanel">
                <div class="form-group">
                    <label>مزوّد الاجتماعات الافتراضي</label>
                    <select name="meeting_provider" class="form-control">
                        <option value="zoom"   {{ ($settings['meeting_provider'] ?? '') == 'zoom'   ? 'selected' : '' }}>Zoom</option>
                        <option value="jitsi"  {{ ($settings['meeting_provider'] ?? '') == 'jitsi'  ? 'selected' : '' }}>Jitsi</option>
                        <option value="google" {{ ($settings['meeting_provider'] ?? '') == 'google' ? 'selected' : '' }}>Google Meet</option>
                    </select>
                </div>
            </div>

            {{-- التسجيل --}}
            <div class="tab-pane fade" id="signup" role="tabpanel">
                @php
                  $kv         = \App\Models\Setting::pluck('value','key')->toArray();
                  $openFlag   = ((int)($kv['signup_open'] ?? 0)) === 1;
                  $until      = $kv['signup_open_until'] ?? null;
                  $isOpenNow  = $openFlag && $until && \Illuminate\Support\Carbon::now()->lt(\Illuminate\Support\Carbon::parse($until));
                  $whatsPrev  = $kv['signup_whatsapp'] ?? env('SIGNUP_WHATSAPP', '+9705XXXXXXXX');
                  $waLinkPrev = 'https://wa.me/' . ltrim($whatsPrev, '+');
                @endphp

                <div class="row">
                    {{-- إعدادات التواصل (واتساب) + معاينة QR  --}}
                    <div class="col-lg-6">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <h5 class="mb-3">إعدادات التواصل (واتساب)</h5>

                                <div class="form-group">
                                    <label>رقم واتساب إدارة المنصة</label>
                                    <input type="text" name="signup_whatsapp" id="whatsInput" class="form-control"
                                           placeholder="+9705XXXXXXXX"
                                           value="{{ $whatsPrev }}">
                                    <small class="form-text text-muted">يُستخدم عند إغلاق التسجيل ويظهر على صفحة التسجيل مع QR.</small>
                                </div>

                                <div class="form-group mb-0">
                                    <label>معاينة QR</label>
                                    <div class="border rounded p-3 d-flex align-items-center">
                                        <img id="qrPreview"
                                             src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($waLinkPrev) }}"
                                             width="180" height="180" class="mr-3" style="border-radius:8px" alt="WhatsApp QR">
                                        <div>
                                            <a id="waLinkPreview" href="{{ $waLinkPrev }}" target="_blank" class="btn btn-outline-success btn-sm">فتح واتساب</a>
                                            <div class="text-muted small mt-2">تتحدّث المعاينة تلقائيًا عند تعديل الرقم.</div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- إدارة حالة التسجيل (أزرار ضمن نفس الفورم باستخدام formaction) --}}
                    <div class="col-lg-6">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <h5 class="mb-1">إدارة التسجيل</h5>
                                        <small class="text-muted">تحكم بفتح/إغلاق التسجيل العام للمستخدمين.</small>
                                    </div>
                                    <span class="badge badge-{{ $isOpenNow ? 'success' : 'secondary' }}" style="font-size:.95rem">
                                        {{ $isOpenNow ? 'مفتوح' : 'مغلق' }}
                                    </span>
                                </div>

                                @if($isOpenNow)
                                  <small class="text-muted d-block mb-2">مفتوح حتى: {{ \Illuminate\Support\Carbon::parse($until)->format('Y-m-d H:i') }}</small>
                                @endif

                                <div class="form-row align-items-center">
                                    <div class="col-auto">
                                        <label class="sr-only" for="minutesOpen">الدقائق</label>
                                        <input type="number" name="minutes" id="minutesOpen" value="120" min="5" class="form-control mb-2" style="max-width:130px">
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit"
                                                class="btn btn-success mb-2"
                                                formmethod="POST"
                                                formaction="{{ route('admin.signup.open') }}">
                                            فتح التسجيل
                                        </button>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit"
                                                class="btn btn-outline-danger mb-2"
                                                formmethod="POST"
                                                formaction="{{ route('admin.signup.close') }}">
                                            إغلاق التسجيل
                                        </button>
                                    </div>
                                </div>

                                <hr>
                                <div class="text-muted">
                                  عند الفتح تظهر صفحة <code>/register</code> نموذج التسجيل، وعند الإغلاق تظهر بطاقة QR للتواصل عبر واتساب.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- row --}}
            </div>{{-- signup --}}
        </div>{{-- tab-content --}}

        <button class="btn btn-success mt-3">حفظ الإعدادات</button>
    </form>
</div>
@endsection

@push('js')
<script>
(function(){
  const input = document.getElementById('whatsInput');
  const img   = document.getElementById('qrPreview');
  const link  = document.getElementById('waLinkPreview');
  if(!input || !img || !link) return;

  function norm(v){ return (v||'').trim().replace(/\s|-/g,''); }
  function update(){
    const phone = norm(input.value);
    const wa    = 'https://wa.me/' + (phone.startsWith('+') ? phone.substring(1) : phone);
    img.src     = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(wa);
    link.href   = wa;
  }
  input.addEventListener('input', update);
})();
</script>
@endpush

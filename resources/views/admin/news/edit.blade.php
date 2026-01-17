@extends('admin.master')
@section('title','تعديل خبر')

@section('content')
<div class="container-fluid" dir="rtl" style="font-family: 'Tajawal', sans-serif;">

  {{-- رأس الصفحة --}}
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i> تعديل خبر</h4>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-right-circle"></i> رجوع للقائمة
      </a>

      {{-- أزرار سريعة (نماذج مستقلة) --}}
      <form action="{{ route('admin.news.toggle-publish', $news) }}" method="post" class="d-inline">
        @csrf @method('PATCH')
        <button type="submit" class="btn {{ $news->is_published ? 'btn-outline-secondary' : 'btn-success' }}">
          <i class="bi {{ $news->is_published ? 'bi-slash-circle' : 'bi-check2-circle' }}"></i>
          {{ $news->is_published ? 'إلغاء النشر' : 'نشر' }}
        </button>
      </form>

      <form action="{{ route('admin.news.toggle-pin', $news) }}" method="post" class="d-inline">
        @csrf @method('PATCH')
        <button type="submit" class="btn {{ $news->is_pinned ? 'btn-outline-warning' : 'btn-warning' }}">
          <i class="bi {{ $news->is_pinned ? 'bi-pin' : 'bi-pin-angle' }}"></i>
          {{ $news->is_pinned ? 'فك التثبيت' : 'تثبيت' }}
        </button>
      </form>
    </div>
  </div>

  {{-- رسائل النظام --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-bold mb-1">تحقق من الحقول التالية:</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- نموذج التعديل (مستقل تمامًا) --}}
  <form id="editForm" action="{{ route('admin.news.update', $news) }}" method="post" enctype="multipart/form-data" class="row g-3">
    @csrf
    @method('PUT')

    {{-- العمود الأيسر: المحتوى --}}
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">

          {{-- العنوان --}}
          <div class="mb-3">
            <label class="form-label">العنوان <span class="text-danger">*</span></label>
            <input type="text" name="title" maxlength="200"
                   value="{{ old('title', $news->title) }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="اكتب عنوان الخبر">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- الملخص + عداد --}}
          <div class="mb-3">
            <label class="form-label d-flex justify-content-between">
              <span>الملخص (اختياري)</span>
              <small class="text-muted"><span id="summaryCount">0</span>/300</small>
            </label>
            <textarea name="summary" rows="3" maxlength="300"
                      class="form-control @error('summary') is-invalid @enderror"
                      placeholder="ملخص قصير للخبر">{{ old('summary', $news->summary) }}</textarea>
            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- المحتوى --}}
          <div class="mb-3">
            <label class="form-label">المحتوى <span class="text-danger">*</span></label>
            <textarea name="body" rows="10"
                      class="form-control @error('body') is-invalid @enderror"
                      placeholder="نص الخبر الكامل">{{ old('body', $news->body) }}</textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
            {{-- إن كنت تستخدم محرر WYSIWYG ضعه هنا --}}
          </div>

          {{-- الوسوم --}}
          <div class="mb-3">
            <label class="form-label">الوسوم (مفصولة بفاصلة ,)</label>
            <input type="text" name="tags"
                   value="{{ old('tags', is_array($news->tags) ? implode(',', $news->tags) : ($news->tags ?? '')) }}"
                   class="form-control @error('tags') is-invalid @enderror"
                   placeholder="تعليم، مسابقات، أنشطة">
            @error('tags') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted">مثال: تعليم, مسابقات, أنشطة</small>
          </div>

        </div>
      </div>
    </div>

    {{-- العمود الأيمن: الإعدادات --}}
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">

          {{-- شارات الحالة --}}
          <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
            <span class="badge {{ $news->is_published ? 'bg-success' : 'bg-secondary' }}">
              {{ $news->is_published ? 'منشور' : 'مسودّة' }}
            </span>
            <span class="badge {{ $news->is_pinned ? 'bg-primary' : 'bg-light text-dark' }}">
              {{ $news->is_pinned ? 'مثبّت' : 'غير مثبت' }}
            </span>
            <span class="badge bg-info text-dark">{{ $news->visibility }}</span>
          </div>

          {{-- الظهور --}}
          <div class="mb-3">
            <label class="form-label">الظهور</label>
            <select name="visibility" class="form-select @error('visibility') is-invalid @enderror">
              @foreach(['public'=>'عام','teachers'=>'المعلمين','students'=>'الطلاب','admins'=>'الإدارة'] as $val=>$label)
                <option value="{{ $val }}" @selected(old('visibility', $news->visibility)===$val)>{{ $label }}</option>
              @endforeach
            </select>
            @error('visibility') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- تاريخ النشر --}}
          <div class="mb-3">
            <label class="form-label">تاريخ/وقت النشر</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"
                   class="form-control @error('published_at') is-invalid @enderror">
            @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted">يُستخدم عند النشر؛ اتركه كما هو للحفاظ على التاريخ الحالي.</small>
          </div>

          {{-- حالتا النشر/التثبيت (تؤثر عند الحفظ) --}}
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_published" value="1"
                     id="pubCheck" {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
              <label class="form-check-label" for="pubCheck">منشور</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_pinned" value="1"
                     id="pinCheck" {{ old('is_pinned', $news->is_pinned) ? 'checked' : '' }}>
              <label class="form-check-label" for="pinCheck">مثبّت</label>
            </div>
          </div>

          {{-- صورة الغلاف --}}
          <div class="mb-3">
            <label class="form-label">صورة الغلاف (اختياري)</label>
            <input type="file" name="cover" accept="image/*"
                   class="form-control @error('cover') is-invalid @enderror" id="coverInput">
            @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2 d-flex align-items-start gap-2">
              <img id="coverPreview"
                   src="{{ $news->cover_path ? asset('storage/'.$news->cover_path) : asset('images/placeholder-news.jpg') }}"
                   alt="Cover preview" class="rounded border" style="width:120px;height:80px;object-fit:cover">
              <small class="text-muted">* رفع صورة جديدة سيستبدل الصورة الحالية.</small>
            </div>
          </div>

          {{-- المؤلف (للعرض فقط) --}}
          <div class="mb-3">
            <label class="form-label">المؤلف</label>
            <input type="text" class="form-control" value="{{ $news->author->name ?? '—' }}" disabled>
          </div>

        </div>

        {{-- فوتر بطاقة الإعدادات: زر الحفظ فقط --}}
        <div class="card-footer d-flex justify-content-between">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> حفظ التعديلات
          </button>
        </div>
      </div>

      <div class="small text-muted">
        آخر تعديل: {{ optional($news->updated_at)->format('Y-m-d H:i') }} —
        أُنشئ: {{ optional($news->created_at)->format('Y-m-d H:i') }}
      </div>
    </div>
  </form> {{-- ← إغلاق نموذج التعديل بالكامل --}}

  {{-- نموذج الحذف مستقل (خارج أي نموذج آخر) --}}
  <form id="deleteForm"
        action="{{ route('admin.news.destroy', $news) }}"
        method="post"
        onsubmit="return confirm('تأكيد حذف هذا الخبر؟ لا يمكن التراجع.')" class="mt-2">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-outline-danger">
      <i class="bi bi-trash"></i> حذف
    </button>
  </form>

</div>
@endsection

@push('scripts')
<script>
  // عداد الملخص
  const summary = document.querySelector('textarea[name="summary"]');
  const counter = document.getElementById('summaryCount');
  function updateCounter(){ if(counter && summary){ counter.textContent = summary.value.length; } }
  if (summary) {
    updateCounter();
    summary.addEventListener('input', updateCounter);
  }

  // معاينة صورة الغلاف
  const input = document.getElementById('coverInput');
  const preview = document.getElementById('coverPreview');
  if (input && preview) {
    input.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => { preview.src = ev.target.result; };
      reader.readAsDataURL(file);
    });
  }
</script>
@endpush

@extends('student.master')

@section('title', 'المحفوظات')

@section('content')
<style>
/* لمسات صغيرة */
:root{
  --brand:var(--student-green-600);
}
.card-stat { border:0; border-radius:1rem; box-shadow:0 8px 24px rgba(0,0,0,.06); }
.card-stat .num { font-size:1.75rem; font-weight:800; }
.badge-soft  { background:var(--student-green-50); color:var(--student-green-700); }

.timeline{
  position:relative; padding-right:1.25rem; margin-right:.75rem;
}
.timeline:before{
  content:""; position:absolute; top:.5rem; right:0; width:3px; height:100%;
  background:linear-gradient(to bottom, var(--brand), transparent);
  border-radius:3px;
}
.timeline-item{
  position:relative; padding:1rem 1rem 1rem 1rem; background:#fff; border-radius:1rem;
  box-shadow:0 8px 24px rgba(0,0,0,.06); margin-bottom:1rem;
}
.timeline-item:before{
  content:""; position:absolute; right:-.62rem; top:1.25rem; width:.8rem; height:.8rem;
  background:var(--brand); border:3px solid #fff; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,.1);
}

.card-hover{ transition:.2s ease; }
.card-hover:hover{ transform:translateY(-2px); box-shadow:0 12px 28px rgba(0,0,0,.1); }
.btn-success {
        background: var(--student-green-600);
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3);
    }
.btn.active{background-color:var(--student-green-700); color:#fff;}
/* شارة الحالة ألوان مرنة (عدّل إن رغبت) */
.badge-status[data-status="completed"] { background:rgba(5,150,105,.12); color:var(--student-green-800); border:1px solid rgba(5,150,105,.28); }
.badge-status[data-status="review"]    { background:linear-gradient(135deg, rgba(5,150,105,.12), rgba(5,150,105,.06)); color:var(--student-green-700); border:1px solid rgba(5,150,105,.2); }
.badge-status[data-status="new"]       { background:var(--student-green-50); color:var(--student-green-700); border:1px solid rgba(5,150,105,.18); }

/* نص صغير ثانوي */
.text-dim{ color:#6c757d; font-size:.925rem; }

/* شبكة البطاقات */
.grid{ display:grid; gap:1rem; }
@media (min-width: 576px){ .grid{ grid-template-columns: repeat(2, 1fr);} }
@media (min-width: 992px){ .grid{ grid-template-columns: repeat(3, 1fr);} }
</style>

<div class="container mt-4">

  <!-- عنوان + إحصاءات سريعة -->
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
      <h2 class="mb-0">محفوظات الطالب</h2>
      <div class="text-muted">تتبّع تقدّمك في الحفظ والمراجعة</div>
    </div>
    <a href="#" onclick="window.print();" class="btn btn-outline-success">
      <i class="bi bi-printer"></i> طباعة
    </a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
      <div class="card card-stat">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted">إجمالي المحفوظات</div>
              <div class="num">{{ $stats['total'] ?? $memorizations->total() }}</div>
            </div>
            <span class="badge badge-soft">All</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-stat">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted">هذا الشهر</div>
              <div class="num">{{ $stats['this_month'] ?? 0 }}</div>
            </div>
            <span class="badge badge-soft">Month</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-stat">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted">آخر 7 أيام</div>
              <div class="num">{{ $stats['last_7_days'] ?? 0 }}</div>
            </div>
            <span class="badge badge-soft">7d</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- شريط البحث والفلاتر -->
  <form class="card mb-4" method="GET">
    <div class="card-body">
      <div class="row g-2">
        <div class="col-12 col-md-4">
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="ابحث باسم السورة / الملاحظات / الجزء …">
        </div>
        <div class="col-6 col-md-2">
          <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="من تاريخ">
        </div>
        <div class="col-6 col-md-2">
          <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="إلى تاريخ">
        </div>
        <div class="col-6 col-md-2">
          <select name="status" class="form-select">
            <option value="all">كل الحالات</option>
            @foreach(($statuses ?? []) as $s)
              <option value="{{ $s }}" @selected(request('status')===$s)>{{ __($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-md-2 d-grid">
          <button class="btn btn-success"><i class="bi bi-funnel"></i> تطبيق</button>
        </div>
      </div>
    </div>
  </form>

  <!-- تبويب العرض: شبكة / خط زمني -->
  <ul class="nav nav-pills justify-content-start gap-2 mb-3" id="viewTabs">
    <li class="nav-item">
      <button class="btn btn-outline-success active" data-target="#gridView">عرض شبكي</button>
    </li>
    <li class="nav-item">
      <button class="btn btn-outline-success" data-target="#timelineView">عرض خط زمني</button>
    </li>
  </ul>

  @if($memorizations->count() == 0)
    <div class="text-center p-5 bg-white rounded-4 shadow-sm">
      <div style="font-size:3rem;">📄</div>
      <h5 class="mt-3 mb-1">لا توجد محفوظات مطابقة</h5>
      <div class="text-muted">جرّب تغيير كلمات البحث أو نطاق التاريخ.</div>
    </div>
  @else
    <!-- الشبكي -->
    <div id="gridView" class="grid">
      @foreach($memorizations as $m)
        <div class="card card-hover">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div>
                <h5 class="mb-1">
                  {{ $m->surah ?? 'سورة غير محدّدة' }}
                </h5>
                <div class="text-dim">
                  الآيات:
                  {{ $m->from_verse ?? '?' }} – {{ $m->to_verse ?? '?' }}
                  @if(!empty($m->juz)) • الجزء {{ $m->juz }} @endif
                </div>
              </div>
              @php $status = $m->status ? strtolower($m->status) : 'new'; @endphp
              <span class="badge badge-status" data-status="{{ $status }}">
                {{ __(''.($m->status ?? 'جديد')) }}
              </span>
            </div>

            @if(!empty($m->notes))
              <p class="mb-2 text-dim" style="max-height:3.6em; overflow:hidden;">
                {{ Str::limit($m->notes, 120) }}
              </p>
            @endif

            <div class="d-flex justify-content-between align-items-center">
              <div class="text-dim">
                <i class="bi bi-calendar3"></i>
                {{ optional($m->created_at)->format('Y-m-d') }}
              </div>

              @if(!empty($m->score))
                <div title="التقييم">
                  @for($i=1; $i<=5; $i++)
                    <i class="bi {{ $i <= (int)ceil($m->score/2) ? 'bi-star-fill' : 'bi-star' }}"></i>
                  @endfor
                </div>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <!-- الخط الزمني -->
    <div id="timelineView" class="d-none">
      @php
        $grouped = $memorizations->getCollection()
                   ->groupBy(fn($x)=> optional($x->created_at)->toDateString() ?? 'غير مؤرّخ');
      @endphp
      @foreach($grouped as $day => $items)
        <h6 class="mt-4 mb-2">{{ $day }}</h6>
        <div class="timeline">
          @foreach($items as $m)
            @php $status = $m->status ? strtolower($m->status) : 'new'; @endphp
            <div class="timeline-item">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <strong>{{ $m->surah ?? 'سورة غير محدّدة' }}</strong>
                  <div class="text-dim">
                    الآيات: {{ $m->from_verse ?? '?' }} – {{ $m->to_verse ?? '?' }}
                    @if(!empty($m->juz)) • الجزء {{ $m->juz }} @endif
                  </div>
                  @if(!empty($m->notes))
                    <div class="mt-2 text-dim">{{ Str::limit($m->notes, 140) }}</div>
                  @endif
                </div>
                <span class="badge badge-status" data-status="{{ $status }}">{{ __($m->status ?? 'جديد') }}</span>
              </div>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

    <div class="mt-4">
{{ $memorizations->links('pagination::bootstrap-5') }}
    </div>
  @endif

</div>

{{-- تفعيل التبديل بين العروض --}}
<script>
  (function(){
    const tabs = document.querySelectorAll('#viewTabs [data-target]');
    tabs.forEach(btn=>{
      btn.addEventListener('click', function(){
        tabs.forEach(b=>b.classList.remove('active'));
        this.classList.add('active');
        document.querySelectorAll('#gridView, #timelineView').forEach(el=>el.classList.add('d-none'));
        document.querySelector(this.dataset.target).classList.remove('d-none');
      });
    });
  })();
</script>
@endsection

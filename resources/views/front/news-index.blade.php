@extends('front.master')
@section('title','الأخبار')

@section('content')
<main class="container" style="padding:24px 0">
  <h2 class="section-title center" style="margin-bottom:10px">الأخبار</h2>
  <p class="muted center" style="margin-bottom:18px">جميع المقالات المنشورة</p>

  @php
    // التقط المصدر كما هو مُمرّر من الكنترولر
    $list = $news ?? ($items ?? []);
  @endphp

  <div class="news-grid">
    @forelse($list as $ne)
      @php
        $title  = $ne->title ?? '—';
        $img    = !empty($ne->cover_path) ? asset('storage/'.$ne->cover_path) : asset('images/placeholder-news.jpg');
        $date   = optional($ne->published_at)->format('Y-m-d') ?? 'غير منشور';
        $author = optional($ne->author)->name ?? 'غير معروف';
        $sum    = \Illuminate\Support\Str::limit(strip_tags($ne->summary ?? $ne->body ?? ''), 150);
        // يدعم slug أو الموديل/المعرّف كما هو
        $url    = route('front.news.show', $ne->slug ?? $ne);
      @endphp

      <article class="news-card">
        <img src="{{ $img }}" alt="{{ $title }}" loading="lazy">
        <div class="card-content">
          <h3 class="ellipsis-2">{{ $title }}</h3>
          <div class="meta-bar" style="display:flex;align-items:center;gap:8px;margin:.35rem 0">
            <span class="dot"></span>
            <span class="rule"></span>
            <span style="font-size:.9rem;color:#6b7280">{{ $author }} • {{ $date }}</span>
          </div>
          <p class="ellipsis-3">{{ $sum }}</p>
        </div>
        <div class="card-footer">
          <span>اقرأ التفاصيل</span>
          <a href="{{ $url }}" class="btn-read">اقرأ المزيد</a>
        </div>
      </article>
    @empty
      <p class="muted center" style="grid-column:1/-1">لا توجد أخبار متاحة حالياً.</p>
    @endforelse
  </div>

  {{-- ترقيم الصفحات إن كان $list Paginator --}}
  @if($list instanceof \Illuminate\Pagination\AbstractPaginator && $list->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:center">
      {{ $list->withQueryString()->links() }}
    </div>
  @endif
</main>
@endsection

@push('css')
<style>
  :root{
    --ink:#0f172a; --muted:#6b7280; --primary:#16a34a; --ring:rgba(22,163,74,.22);
    --card:#fff; --border:#eef2f7;
  }

  /* تخطيط الشبكة */
  .news-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:18px;
    align-items:stretch;
  }

  /* بطاقة الخبر */
  .news-card{
    position:relative;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 10px 28px rgba(0,0,0,.06);
    transform:translateY(6px) scale(.985);
    opacity:0;
    transition:
      transform .45s cubic-bezier(.22,.61,.36,1),
      box-shadow .35s ease,
      opacity .45s ease;
    will-change: transform, box-shadow;
  }
  .news-card.is-visible{ transform:translateY(0) scale(1); opacity:1; }
  .news-card:hover{
    box-shadow:0 18px 48px rgba(0,0,0,.10);
  }

  /* صورة مع طبقة لمعان خفيفة */
  .news-card img{
    width:100%; height:180px; object-fit:cover; display:block;
    transform-origin:center;
    transition: transform .6s cubic-bezier(.22,.61,.36,1), filter .3s ease;
  }
  .news-card:hover img{ transform:scale(1.04); filter:saturate(1.05); }

  /* محتوى */
  .news-card .card-content{ padding:14px 16px; }
  .news-card h3{ margin:0 0 6px; line-height:1.35; font-weight:800; color:var(--ink); }
  .news-card p{ margin:8px 0 0; color:#374151; }

  /* شريط الميتا */
  .meta-bar{ color:var(--muted); font-size:.92rem; }
  .meta-bar .dot{ width:6px; height:6px; border-radius:50%; background:#cbd5e1; }
  .meta-bar .rule{ flex:1; height:1px; background:linear-gradient(90deg,#e5e7eb,transparent); }

  /* تذييل البطاقة */
  .news-card .card-footer{
    display:flex; justify-content:space-between; align-items:center;
    border-top:1px solid var(--border); padding:10px 14px;
    background:#fcfcfd;
  }
  .btn-read{
    display:inline-flex; align-items:center; gap:.45rem;
    padding:.5rem .8rem; border-radius:10px; text-decoration:none;
    background:#fff; border:1px solid var(--border); color:var(--ink);
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
  }
  .btn-read:hover{
    transform:translateY(-1px);
    box-shadow:0 8px 20px var(--ring);
    background:#fff;
  }

  /* تأثير ميلان لطيف عند التحويم */
  .news-card[data-tilt="on"]{ transform-style:preserve-3d; }
  .news-card[data-tilt="on"] .card-content,
  .news-card[data-tilt="on"] .card-footer{ transform:translateZ(10px); }

  /* لمعان تحميل للصورة */
  .news-card img[data-loading="1"]{
    filter:brightness(.96);
    background:linear-gradient(90deg,#f2f4f8,#e9edf5,#f2f4f8);
    background-size:200% 100%;
    animation:shimmer 1.2s linear infinite;
  }
  @keyframes shimmer{
    0%{ background-position:0% 0; } 100%{ background-position:200% 0; }
  }

  /* العناوين والنصوص العامة */
  .section-title.center{ font-weight:900; }
  .muted.center{ color:var(--muted); }

  /* احترام تفضيل تقليل الحركة */
  @media (prefers-reduced-motion: reduce){
    .news-card, .news-card img, .btn-read{ transition:none !important; animation:none !important; }
  }
</style>
@endpush

@push('js')
<script>
(function(){
  // اظهار بطاقات الأخبار بانسيابية عند دخولها المنظور
  const cards = document.querySelectorAll('.news-card');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        e.target.classList.add('is-visible');
        io.unobserve(e.target);
      }
    });
  },{rootMargin:'-5% 0px -5% 0px', threshold:.12});
  cards.forEach(c=>io.observe(c));

  // إضافة حالة تحميل للصور ثم إزالتها عند اكتمالها
  cards.forEach(card=>{
    const img = card.querySelector('img');
    if(!img) return;
    if(!img.complete){ img.setAttribute('data-loading','1'); }
    img.addEventListener('load', ()=> img.removeAttribute('data-loading'), {once:true});
  });

  // ميلان لطيف حسب مؤشر الفأرة
  const maxTilt = 6; // درجات
  function onMove(e){
    const r = this.getBoundingClientRect();
    const x = ((e.clientX - r.left)/r.width - .5) * 2;  // -1 .. 1
    const y = ((e.clientY - r.top )/r.height- .5) * 2;
    this.style.transform = `rotateX(${(-y*maxTilt).toFixed(2)}deg) rotateY(${(x*maxTilt).toFixed(2)}deg)`;
  }
  function onLeave(){
    this.style.transform = '';
  }
  cards.forEach(card=>{
    card.dataset.tilt = 'on';
    card.addEventListener('mousemove', onMove);
    card.addEventListener('mouseleave', onLeave);
    // اللمس: إلغاء الميلان لتجنّب القفز
    card.addEventListener('touchstart', ()=>{ card.removeEventListener('mousemove', onMove); }, {passive:true});
  });
})();
</script>
@endpush

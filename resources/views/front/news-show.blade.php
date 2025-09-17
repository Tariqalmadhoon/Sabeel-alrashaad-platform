@extends('front.master')
@section('title', $news->title ?? 'الخبر')
@push('css')
<style>


/* Breadcrumb */
.breadcrumb-rtl ol{display:flex; flex-wrap:wrap; gap:6px; list-style:none; padding:0; margin:0 0 12px; color:var(--muted); font-size:.92rem}
.breadcrumb-rtl a{text-decoration:none; color:inherit}
.breadcrumb-rtl li:last-child{color:var(--ink); font-weight:600}

/* Hero */
.hero-wrap{position:relative; border-radius:18px; overflow:hidden; margin-bottom:18px}
.hero-bg{position:absolute; inset:0; background-size:cover; background-position:center; filter:blur(20px) saturate(1.2); transform:scale(1.1)}
.hero-img{width:100%; height:clamp(220px, 38vw, 440px); object-fit:cover; display:block; position:relative}
.hero-overlay{position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,.15), rgba(0,0,0,.35));}
.hero-content{position:absolute; inset-inline:0; bottom:0; padding:18px 18px 22px; color:#fff; text-align:center}
.news-title{margin:0 0 8px; font-weight:800; line-height:1.2; text-shadow:0 2px 12px rgba(0,0,0,.25)}
.news-meta{display:flex; gap:10px; justify-content:center; align-items:center; flex-wrap:wrap; font-size:.95rem}
.chip{display:inline-flex; gap:6px; align-items:center; background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.25); padding:.28rem .6rem; border-radius:999px; backdrop-filter: blur(4px)}
.dot{width:5px; height:5px; border-radius:50%; background:rgba(255,255,255,.7)}

/* Summary + body */
.news-summary{background:#fff; border:1px solid #f0f3f7; padding:14px 16px; border-radius:12px; margin: 16px auto 20px; max-width: 900px; color:var(--ink); box-shadow:0 6px 18px rgba(0,0,0,.04)}
.news-body{max-width: 900px; margin:0 auto; line-height:1.95; font-size:1.06rem; color:#1f2937}
.news-body img{max-width:100%; height:auto; border-radius:12px; box-shadow:0 8px 26px rgba(0,0,0,.06)}
.news-body h2,.news-body h3{margin-top:1.4em}
.prose blockquote{margin:1.2em 0; padding:10px 14px; border-inline-start:3px solid var(--primary); background:#f8fbff; border-radius:10px}

/* Actions */
.actions-bar{display:flex; align-items:center; justify-content:space-between; gap:10px; margin-top:18px}
.tags{display:flex; flex-wrap:wrap; gap:8px}
.tag{background:#eef2ff; color:#3730a3; padding:.18rem .55rem; border-radius:999px; font-size:.85rem; border:1px solid #e0e7ff}
.right-actions{display:flex; gap:8px; flex-wrap:wrap}

/* Buttons */
.btn-primary,.btn-ghost{display:inline-flex; align-items:center; gap:.45rem; padding:.6rem 1rem; border-radius:10px; text-decoration:none; transition:.18s ease; cursor:pointer}
.btn-primary{background:var(--primary); color:#fff; box-shadow:0 8px 24px var(--ring)}
.btn-primary:hover{background:var(--primary-600); transform:translateY(-1px)}
.btn-ghost{background:#fff; color:var(--ink); border:1px solid #e5e7eb}
.btn-ghost:hover{box-shadow:0 6px 18px rgba(0,0,0,.06); transform:translateY(-1px)}

/* Related */
.soft{border:0; border-top:1px solid #eceff4; margin:28px 0}
.related-title{margin-bottom:12px}
.related-grid{display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:18px}
.news-card{background:var(--card); border-radius:14px; overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,.06); display:flex; flex-direction:column}
.news-card img{width:100%; height:170px; object-fit:cover}
.card-content{padding:12px 14px}
.card-footer{display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-top:1px solid #f1f5f9; font-size:.92rem}
.card-footer a{text-decoration:none; font-weight:600}

/* Helpers */
.ellipsis-2{-webkit-line-clamp:2; display:-webkit-box; -webkit-box-orient:vertical; overflow:hidden}
.ellipsis-3{-webkit-line-clamp:3; display:-webkit-box; -webkit-box-orient:vertical; overflow:hidden}

/* Reading progress */
#readingProgress{position:fixed; top:0; inset-inline:0; height:3px; background:linear-gradient(90deg, var(--primary), #22c55e); transform-origin:left; transform:scaleX(0); z-index:9999}

@media (max-width: 640px){
  .news-body{font-size:1rem; padding:0 6px}
  .hero-content{padding:12px}
  .news-title{font-size:1.35rem}
}
</style>
@endpush
@section('content')
<section class="news-show">
  <div class="container">

    {{-- مسار تنقّل --}}
    <nav class="breadcrumb-rtl" aria-label="breadcrumb">
      <ol>
        <li><a href="{{ url('/') }}">الرئيسية</a></li>
        <li><a href="{{ route('front.news.index') }}">الأخبار</a></li>
        <li aria-current="page">{{ \Illuminate\Support\Str::limit($news->title, 60) }}</li>
      </ol>
    </nav>

    {{-- هيرو --}}
    <div class="hero-wrap">
      <div class="hero-bg" style="background-image:url('{{ $news->cover_url }}');"></div>
      <img src="{{asset('storage/'.$news->cover_path) }}" alt="{{ $news->title }}" class="hero-img" loading="lazy">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1 class="news-title">{{ $news->title }}</h1>
        <div class="news-meta">
          <span class="chip"><i class="fas fa-user"></i>{{ optional($news->author)->name ?? 'غير معروف' }}</span>
          <span class="dot"></span>
          <span class="chip"><i class="fas fa-calendar-alt"></i>{{ optional($news->published_at)->format('Y-m-d H:i') ?? 'غير منشور' }}</span>
          @php $words = str_word_count(strip_tags($news->body)); $mins = max(1, ceil($words/200)); @endphp
          <span class="dot"></span>
          <span class="chip"><i class="fas fa-clock"></i> قراءة {{ $mins }} دقيقة</span>
        </div>
      </div>
    </div>

    {{-- ملخص --}}
    @if(!empty($news->summary))
      <p class="news-summary">{{ $news->summary }}</p>
    @endif

    {{-- المحتوى --}}
    <article class="news-body prose">
      {!! $news->body !!}
    </article>

    {{-- وسوم + إجراءات --}}
    <div class="actions-bar">
      <div class="tags">
        @if(!empty($news->tags) && is_array($news->tags))
          @foreach($news->tags as $t)
            <span class="tag">{{ $t }}</span>
          @endforeach
        @endif
      </div>
      <div class="right-actions">
        <button class="btn-ghost" id="copyLinkBtn" type="button"><i class="fas fa-link"></i> نسخ الرابط</button>
        <button class="btn-ghost" onclick="window.print()" type="button"><i class="fas fa-print"></i> طباعة</button>
        <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode(request()->fullUrl()) }}"
           target="_blank" rel="noopener" class="btn-ghost">
          <i class="fab fa-twitter"></i> مشاركة
        </a>
      </div>
    </div>

    {{-- تنقّل --}}
    <div class="news-nav">
      <a href="{{ url()->previous() }}" class="btn-ghost"><i class="fas fa-arrow-right"></i> رجوع</a>
      <a href="{{ route('front.news.index') }}" class="btn-primary">كل الأخبار</a>
    </div>

     @if(!empty($related) && $related->count())
      <hr class="soft">
      <h3 class="related-title">مقالات قد تهمّك</h3>
      <div class="news-grid related-grid">
        @foreach($related as $ne)
          <article class="news-card">
            <img src="{{asset('storage/'.$ne->cover_path) }}" alt="{{ $ne->title }}" loading="lazy">
            <div class="card-content">
              <h4 class="ellipsis-2">{{ $ne->title }}</h4>
              <p class="ellipsis-3">{{ \Illuminate\Support\Str::limit(strip_tags($ne->summary ?: $ne->body), 120) }}</p>
            </div>
            <div class="card-footer">
              <span>{{ optional($ne->published_at)->format('Y-m-d') }}</span>
              <a href="{{ route('front.news.show', $ne->slug) }}">اقرأ</a>
            </div>
          </article>
        @endforeach
      </div>
    @endif

  </div>

  {{-- شريط تقدّم القراءة --}}
  <div id="readingProgress"></div>
</section>
@endsection



@push('scripts')
<script>
(function(){
  // نسخ الرابط
  const btn = document.getElementById('copyLinkBtn');
  if(btn){
    btn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        btn.classList.add('copied');
        btn.innerHTML = '<i class="fas fa-check"></i> تم النسخ';
        setTimeout(()=>{ btn.classList.remove('copied'); btn.innerHTML = '<i class="fas fa-link"></i> نسخ الرابط';}, 1500);
      } catch(e){ alert('لم يتم النسخ، انسخ الرابط يدويًا.'); }
    });
  }

  // شريط تقدّم القراءة
  const bar = document.getElementById('readingProgress');
  const article = document.querySelector('.news-body');
  function updateProgress(){
    if(!article) return;
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const articleTop = article.offsetTop;
    const articleHeight = article.offsetHeight;
    const progress = Math.min(Math.max((scrollTop - articleTop) / (articleHeight - window.innerHeight), 0), 1);
    bar.style.transform = 'scaleX(' + progress + ')';
  }
  document.addEventListener('scroll', updateProgress, {passive:true});
  window.addEventListener('resize', updateProgress);
  updateProgress();
})();
</script>
@endpush

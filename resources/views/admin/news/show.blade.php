@extends('layouts.public')
@section('title', $news->title)

@push('meta')
  <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($news->summary ?: $news->body), 160) }}">
  <meta property="og:title" content="{{ $news->title }}">
  <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($news->summary ?: $news->body), 160) }}">
  @if($news->cover_path)
    <meta property="og:image" content="{{ asset('storage/'.$news->cover_path) }}">
  @endif
@endpush

@section('content')
<section class="py-5">
  <div class="container" dir="rtl">
    <nav class="mb-3">
      <a href="{{ route('news.index') }}" class="text-decoration-none">&larr; الرجوع للأخبار</a>
    </nav>

    <article class="news-single shadow-sm rounded-3 overflow-hidden bg-white">
      @if($news->cover_path)
        <div class="ratio ratio-21x9 bg-light">
          <img src="{{ asset('storage/'.$news->cover_path) }}" alt="{{ $news->title }}" class="w-100 h-100 object-fit-cover">
        </div>
      @endif

      <div class="p-4 p-md-5">
        <h1 class="fw-bold mb-2">{{ $news->title }}</h1>

        <div class="text-muted small d-flex flex-wrap align-items-center gap-2 mb-4">
          <i class="fa fa-calendar"></i>
          <span>{{ optional($news->published_at)->translatedFormat('d F Y - H:i') }}</span>
          <span>•</span>
          <i class="fa fa-user"></i>
          <span>{{ optional($news->author)->name ?? 'الإدارة' }}</span>
          @if($news->is_pinned)
            <span class="badge bg-warning text-dark ms-2">مثبّت</span>
          @endif
        </div>

        <div class="content fs-5 lh-lg">
          {{-- إن كان body HTML، استخدم {!! !!} --}}
          {!! $news->body !!}
        </div>

        @if(!empty($news->tags))
          <div class="mt-4">
            @foreach((array) json_decode($news->tags, true) as $tag)
              <a class="badge bg-light text-dark me-1 text-decoration-none" href="{{ route('news.index') }}?tag={{ urlencode($tag) }}">#{{ $tag }}</a>
            @endforeach
          </div>
        @endif

        <hr class="my-4">

        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener">مشاركة</a>
            <a class="btn btn-outline-secondary btn-sm" href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}" target="_blank" rel="noopener">تغريد</a>
          </div>

          <div class="d-flex gap-2">
            @if($prev)
              <a class="btn btn-light btn-sm" href="{{ route('news.show', $prev) }}">&larr; السابق</a>
            @endif
            @if($next)
              <a class="btn btn-light btn-sm" href="{{ route('news.show', $next) }}">التالي &rarr;</a>
            @endif
          </div>
        </div>
      </div>
    </article>
  </div>
</section>
@endsection

@push('styles')
<style>
  .news-single .content img{max-width:100%;height:auto;border-radius:12px;margin:12px 0}
  .object-fit-cover{object-fit:cover}
  body{font-family: 'Tajawal', system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";}
</style>
@endpush

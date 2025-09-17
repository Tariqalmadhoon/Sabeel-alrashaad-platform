<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $newsList = News::query()
            ->where('is_published', 1)
            ->latest('published_at')
            ->take(12)
            ->get();

        return view('front.news-index', compact('newsList')); // اختياري
    }

    public function show(News $news)
    {
        // خبراء أيضاً: جلب أخبار مشابهة (اختياري)
        $related = News::where('id', '!=', $news->id)
            ->where('is_published', 1)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('front.news-show', [
            'news' => $news->load('author'),
            'related' => $related,
        ]);
    }
}

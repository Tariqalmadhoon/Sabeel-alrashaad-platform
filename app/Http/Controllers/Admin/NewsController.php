<?php

 namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $q = News::with('author')
            ->when($request->filled('search'), fn($qq)=>$qq->where(fn($x)=>$x
                ->where('title','like','%'.$request->search.'%')
                ->orWhere('summary','like','%'.$request->search.'%')))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)->withQueryString();

        return view('admin.news.index', ['items' => $q]);
    }

    public function create() { return view('admin.news.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'summary'     => 'nullable|string|max:300',
            'body'        => 'required|string',
            'visibility'  => 'required|in:public,teachers,students,admins',
            'cover'       => 'nullable|image|max:2048',
            'tags'        => 'nullable|string', // comma separated
            'is_published'=> 'sometimes|boolean',
            'is_pinned'   => 'sometimes|boolean',
            'published_at'=> 'nullable|date',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('news','public');
        }

        $news = News::create([
            'title'        => $data['title'],
            'summary'      => $data['summary'] ?? null,
            'body'         => $data['body'],
            'visibility'   => $data['visibility'],
            'cover_path'   => $coverPath,
            'tags'         => isset($data['tags']) ? array_filter(array_map('trim', explode(',', $data['tags']))) : null,
            'is_published' => (bool)($data['is_published'] ?? false),
            'is_pinned'    => (bool)($data['is_pinned'] ?? false),
            'published_at' => $data['published_at'] ?? now(),
            'author_id'    => auth()->id(),
        ]);

        return redirect()->route('admin.news.index')->with('ok','تم إضافة الخبر بنجاح');
    }

    public function edit(News $news) { return view('admin.news.edit', compact('news')); }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'summary'     => 'nullable|string|max:300',
            'body'        => 'required|string',
            'visibility'  => 'required|in:public,teachers,students,admins',
            'cover'       => 'nullable|image|max:2048',
            'tags'        => 'nullable|string',
            'is_published'=> 'sometimes|boolean',
            'is_pinned'   => 'sometimes|boolean',
            'published_at'=> 'nullable|date',
        ]);

        if ($request->hasFile('cover')) {
            if ($news->cover_path) Storage::disk('public')->delete($news->cover_path);
            $news->cover_path = $request->file('cover')->store('news','public');
        }

        $news->fill([
            'title'        => $data['title'],
            'summary'      => $data['summary'] ?? null,
            'body'         => $data['body'],
            'visibility'   => $data['visibility'],
            'tags'         => isset($data['tags']) ? array_filter(array_map('trim', explode(',', $data['tags']))) : null,
            'is_published' => (bool)($data['is_published'] ?? $news->is_published),
            'is_pinned'    => (bool)($data['is_pinned'] ?? $news->is_pinned),
            'published_at' => $data['published_at'] ?? $news->published_at,
        ])->save();

        return redirect()->route('admin.news.index')->with('ok','تم تحديث الخبر');
    }

    public function destroy(News $news)
    {
        if ($news->cover_path) Storage::disk('public')->delete($news->cover_path);
        $news->delete();
        return back()->with('ok','تم حذف الخبر');
    }

    public function togglePublish(News $news)
    {
        $news->is_published = ! $news->is_published;
        $news->published_at = $news->is_published ? now() : $news->published_at;
        $news->save();
        return back()->with('ok','تم تحديث حالة النشر');
    }

    public function togglePin(News $news)
    {
        $news->is_pinned = ! $news->is_pinned;
        $news->save();
        return back()->with('ok','تم تحديث التثبيت');
    }



     public function show(News $news)
    {
        // منع فتح المسودة/الخاص إذا وصل بالرابط
        if (!$news->is_published || (!is_null($news->visibility) && $news->visibility !== 'public')) {
            abort(404);
        }

        // خبران للتنقّل
        $prev = News::publishedPublic()->where('published_at', '<', $news->published_at)->first();
        $next = News::publishedPublic()->where('published_at', '>', $news->published_at)->orderBy('published_at')->first();

        return view('news.show', compact('news', 'prev', 'next'));
    }

}

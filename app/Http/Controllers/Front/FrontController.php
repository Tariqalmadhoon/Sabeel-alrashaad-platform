<?php

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\User;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Models\FeaturedNomination;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;


class FrontController extends Controller
{
    public function index(){


    $studentsF = FeaturedNomination::with(['student:id,name', 'group:id,name', 'center:id,name'])
    ->where('status', 'published')        // فلترة المنشور فقط
    ->latest('published_at')
    ->take(6)                              // اختياري
    ->get();

    $news = News::all();


          $stats = Cache::remember('landing.stats', 300, function () {
            return [
                'students' => User::where('role', 'student')->count(),
                'teachers' => User::where('role', 'teacher')->count(),
                'centers'  => Center::count(),
            ];
        });

        return view('front.index' , compact('studentsF' ,'news' ,'stats'));


    }
}

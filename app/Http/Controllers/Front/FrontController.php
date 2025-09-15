<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeaturedNomination;
use App\Models\News;

class FrontController extends Controller
{
    public function index(){


        $studentsF = FeaturedNomination::with(['student:id,name', 'group:id,name', 'center:id,name'])
    ->where('status', 'published')        // فلترة المنشور فقط
    ->latest('published_at')
    ->take(6)                              // اختياري
    ->get();

    $news = News::all();


        return view('front.index' , compact('studentsF' ,'news'));







    }
}

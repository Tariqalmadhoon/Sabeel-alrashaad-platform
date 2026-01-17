<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
 use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Front\NewsController;
 use App\Http\Controllers\front\FrontController;


use App\Http\Controllers\Admin\CenterController;
use App\Http\Controllers\front\PrayerTimesController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

use App\Http\Controllers\Front\ContactController;
use App\Models\News;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('front.index');
// });



 Route::get('/', [FrontController::class, 'index'])->name('front.index2');
 Route::get('/prayer-times', [PrayerTimesController::class, 'index'])
     ->name('prayer.times');
 Route::get('/prayer-times/pdf', [PrayerTimesController::class, 'downloadPdf'])->name('prayer.pdf');

     Route::get('/news', [NewsController::class, 'index'])->name('front.news.index'); // إن حبيت لائحة كاملة
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('front.news.show');



Route::get('/news', function () {
    $news = News::with('author')
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->paginate(12)
        ->withQueryString();

    return view('front.news-index', compact('news'));
})->name('front.news.index');



Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::redirect('/dashboard', '/admin');




// Route::prefix(LaravelLocalization::setLocale())->middleware('auth' , 'is_admin')->group(function(){
// Route::prefix('admin')->name('admin.')->group(function(){

//     Route::get('/' , [AdminController::class , 'index'])->name('index');

//   Route::resource('centers', CenterController::class)
//                   ->only(['index', 'create', ' store']);

// });
// });



require __DIR__.'/auth.php';

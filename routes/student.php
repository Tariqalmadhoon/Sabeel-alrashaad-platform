<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\ProfileController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\student\SessionsController;
use App\Http\Controllers\Student\RevisionController;



use App\Http\Controllers\student\MemorizationController;
use App\Http\Controllers\student\RemoteSessionController;
use App\Http\Controllers\Chat\MessageController as ChatMsg;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Chat\ConversationController as ChatConv;
use App\Http\Controllers\Student\DrillController as StudentDrill;
use App\Http\Controllers\NotificationController;



/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/dashboard', '/student/dashboard');

Route::prefix(LaravelLocalization::setLocale())->middleware('auth', 'is_student')->group(function () {
    Route::prefix('student')->name('student.')->group(function () {

        // المسارات الخاصة بلوحة تحكم الطالب
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/progress', [StudentController::class, 'progress'])->name('progress');

//    Route::get('sessions' , [SessionsController::class , 'index'])->name('sessions');

        Route::get('/memorization' , [MemorizationController::class , 'index'])->name('memorization');
        Route::get('/revision' , [RevisionController::class , 'index'])->name('revision');

        Route::resource('remote-sessions', RemoteSessionController::class);






        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'profile_data'])->name('profile_data');
        Route::post('/check-password', [ProfileController::class, 'check_password'])->name('check_password');




Route::prefix('drills')->name('drills.')->group(function () {
    Route::get('/', [StudentDrill::class, 'index'])->name('index');
    Route::get('/{drill}/start', [StudentDrill::class, 'start'])->name('start');
    Route::post('/{drill}/submit', [StudentDrill::class, 'submit'])->name('submit');
    Route::get('/attempts/history', [StudentDrill::class, 'history'])->name('history'); // اختياري
    Route::get('/attempts/{attempt}', [StudentDrill::class, 'showAttempt'])->name('attempt.show'); // اختياري
});






        Route::get('/chat', [ChatConv::class, 'index'])->name('chat.index');
Route::get('/chat/{conversation}', [ChatConv::class, 'show'])->name('chat.show');
Route::post('/chat/{conversation}/messages', [ChatMsg::class, 'store'])->name('chat.messages.store');
Route::post('/chat/{conversation}/read', [ChatMsg::class, 'markRead'])->name('chat.messages.read');


    });




       // علِّم إشعارًا واحدًا كمقروء
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // علِّم الكل كمقروء
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read_all');


});

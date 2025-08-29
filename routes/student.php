<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\ProfileController;
use App\Http\Controllers\Student\StudentController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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



        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'profile_data'])->name('profile_data');
        Route::post('/check-password', [ProfileController::class, 'check_password'])->name('check_password');


    });
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\CenterController;
use App\Http\Controllers\Admin\GroupsController;
use App\Http\Controllers\Admin\RevisionsController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Teacher\RevisionController;
use App\Http\Controllers\Admin\ProfileController;

use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\EvaluationController;
use App\Http\Controllers\Admin\MemorizationsController;

use App\Http\Controllers\Teacher\MemorizationController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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




Route::redirect('/dashboard', '/admin');


Route::prefix(LaravelLocalization::setLocale())->middleware('auth', 'is_admin')->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('users', UsersController::class);
        Route::resource('enrollments', EnrollmentController::class);
        Route::resource('attendances', AttendanceController::class);
        Route::resource('memorizations', MemorizationsController::class);
        Route::resource('revisions', RevisionsController::class);
        Route::get('centers/groups/{id}',[EnrollmentController::class,'getGroup']);

        Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
        Route::post('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');




        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'profile_data'])->name('profile_data');
        Route::post('/check-password', [ProfileController::class, 'check_password'])->name('check_password');


        Route::resource('centers', CenterController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('groups', GroupsController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);





        /*pdf*/

   Route::get('centers/export/excel', [CenterController::class, 'exportExcel'])->name('centers.export.excel');
    Route::get('centers/export/pdf',   [CenterController::class, 'exportPdf'])->name('centers.export.pdf');

     Route::get('groups/export/excel', [GroupsController::class, 'exportExcel'])->name('groups.export.excel');
    Route::get('groups/export/pdf',   [GroupsController::class, 'exportPdf'])->name('groups.export.pdf');
     Route::get('memorizations/export/excel', [MemorizationsController::class, 'exportExcel'])->name('memorizations.export.excel');
    Route::get('memorizations/export/pdf',   [MemorizationsController::class, 'exportPdf'])->name('memorizations.export.pdf');

    Route::get('teachers',[AdminController::class, 'getTeachers'])->name('getTeachers');


    });
});

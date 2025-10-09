<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Supervisor\UsersController;
use App\Http\Controllers\Supervisor\GroupsController;
use App\Http\Controllers\Supervisor\ProfileController;
// use App\Http\Controllers\Supervisor\ReportsController;
use App\Http\Controllers\Supervisor\StudentController;
use App\Http\Controllers\Supervisor\RevisionController;
use App\Http\Controllers\Supervisor\DashboardController;
use App\Http\Controllers\Supervisor\RevisionsController;
use App\Http\Controllers\Supervisor\AttendanceController;
use App\Http\Controllers\Supervisor\EnrollmentController;
use App\Http\Controllers\Supervisor\EvaluationController;
use App\Http\Controllers\Chat\MessageController as ChatMsg;

use App\Http\Controllers\Supervisor\MemorizationController;
use App\Http\Controllers\Supervisor\ReportReviewController;


use App\Http\Controllers\Supervisor\MemorizationsController;
use App\Http\Controllers\Supervisor\RemoteSessionController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Chat\ConversationController as ChatConv;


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

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'web',
        'auth',
        'is_supervisor',
        'localize',
        'localizationRedirect',
        'localeSessionRedirect',
        'localeViewPath'
    ]
], function () {
    Route::prefix('supervisor')->name('supervisor.')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::resource('users', UsersController::class);
        Route::resource('groups', GroupsController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('enrollments', EnrollmentController::class);
        Route::resource('memorizations', MemorizationsController::class);
        Route::resource('revisions', RevisionsController::class);
    //  Route::resource('reports', ReportsController::class);


       Route::get('/reports',               [ReportReviewController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}',      [ReportReviewController::class, 'show'])->name('reports.show');
        Route::post('/reports/{report}/approve', [ReportReviewController::class, 'approve'])->name('reports.approve');
        Route::post('/reports/{report}/reject',  [ReportReviewController::class, 'reject'])->name('reports.reject');



        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'profile_data'])->name('profile_data');
        Route::post('/check-password', [ProfileController::class, 'check_password'])->name('check_password');

        Route::resource('students', StudentController::class);
        Route::get('students/{id}/profile', [StudentController::class, 'show'])->name('students.profile');

        Route::get('/st_profile', [StudentController::class, 'st_profile'])->name('st_profile');
        Route::put('/st_profile/{id}', [StudentController::class, 'st_profile_data'])->name('st_profile_data');

        Route::resource('attendances', AttendanceController::class);
       Route::resource('evaluations', EvaluationController::class)->only(['index']);
    Route::get('evaluations/export', [EvaluationController::class, 'export'])->name('evaluations.export');
        Route::resource('remote-sessions', RemoteSessionController::class);



        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read',[NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
        Route::post('/notifications/read-all',[NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');


        Route::get('groups/{group}', [GroupsController::class, 'show'])->name('groups.show');




        Route::get('users/export/excel', [UsersController::class, 'exportExcel'])->name('users.export.excel');
        Route::get('users/export/pdf', [UsersController::class, 'exportPdf'])->name('users.export.pdf');




        Route::get('/chat', [ChatConv::class, 'index'])->name('chat.index');
        Route::get('/chat/{conversation}', [ChatConv::class, 'show'])->name('chat.show');
        Route::post('/chat/{conversation}/messages', [ChatMsg::class, 'store'])->name('chat.messages.store');
        Route::post('/chat/{conversation}/read', [ChatMsg::class, 'markRead'])->name('chat.messages.read');






        //Teachers pdf & excel
        Route::get(
            '/teachers/export/excel',
            [UsersController::class, 'exportTeachersExcel']
        )->name('teachers.export.excel');

        Route::get(
            '/teachers/export/pdf',
            [App\Http\Controllers\Supervisor\UsersController::class, 'exportTeachersPdf']
        )->name('teachers.export.pdf');




        //Groups pdf & excel
        Route::get(
            '/groups/export/excel',
            [GroupsController::class, 'exportGroupsExcel']
        )->name('groups.export.excel');

        Route::get(
            '/groups/export/pdf',
            [App\Http\Controllers\Supervisor\GroupsController::class, 'exportGroupsPdf']
        )->name('groups.export.pdf');
    });





});

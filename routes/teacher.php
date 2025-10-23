<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RemoteSessionController;

use App\Http\Controllers\Teacher\ReportController;
use App\Http\Controllers\Teacher\ProfileController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Teacher\RevisionController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\EvaluationController;
use App\Http\Controllers\Teacher\MemorizationController;

        use App\Http\Controllers\Teacher\ChannelRequestController;




use App\Http\Controllers\Chat\MessageController as ChatMsg;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Teacher\FeaturedNominationController;

use App\Http\Controllers\Chat\ConversationController as ChatConv;
use App\Http\Controllers\Teacher\DrillController as TeacherDrill;
use App\Http\Controllers\Teacher\DrillAttemptController as TeacherDrillAttempt;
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



Route::prefix(LaravelLocalization::setLocale())
    ->middleware(['auth', 'is_teacher'])
    ->prefix('teacher')->name('teacher.')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        // Route::get('teacher/{id}/profile', [ProfileController::class , 'profile'])->name('profile');
        //     Route::post('/profile/photo', [ProfileController::class, 'updateProfileImage'])->name('profile.updatePhoto');
        // Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');




        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'profile_data'])->name('profile_data');
        Route::post('/check-password', [ProfileController::class, 'check_password'])->name('check_password');


        Route::resource('students', StudentController::class);
        // Route::get('students/{id}/profile', [StudentController::class, 'profile'])->name('students.profile');

        Route::get('students/{id}/profile', [StudentController::class, 'show'])->name('students.profile');



        Route::get('/st_profile', [StudentController::class, 'st_profile'])->name('st_profile');
        Route::put('/st_profile/{id}', [StudentController::class, 'st_profile_data'])->name('st_profile_data');
        // Route::post('/check-password', [StudentController::class, 'check_password'])->name('check_password');








        Route::resource('attendances', AttendanceController::class);
        Route::resource('memorization', MemorizationController::class);
        Route::resource('revisions', RevisionController::class);
        Route::resource('evaluations', EvaluationController::class);
        Route::resource('remote-sessions', RemoteSessionController::class);
        Route::resource('featured-nominations', FeaturedNominationController::class);





        Route::prefix('drills')->name('drills.')->group(function () {
            Route::get('/', [TeacherDrill::class, 'index'])->name('index');
            Route::get('/create', [TeacherDrill::class, 'create'])->name('create');
            Route::post('/', [TeacherDrill::class, 'store'])->name('store');

            Route::get('/{drill}/attempts', [TeacherDrillAttempt::class, 'index'])->name('attempts.index');
            Route::get('/attempts/{attempt}', [TeacherDrillAttempt::class, 'show'])->name('attempts.show');
            Route::post('/attempts/{attempt}/grade', [TeacherDrillAttempt::class, 'grade'])->name('attempts.grade');
        });




Route::get('channel-requests/create', [ChannelRequestController::class,'create'])->name('channel_requests.create');
Route::post('channel-requests', [ChannelRequestController::class,'store'])->name('channel_requests.store');


           Route::get('/reports',[ReportController::class,'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class,'create'])->name('reports.create');
    Route::post('/reports',       [ReportController::class,'store'])->name('reports.store');
    Route::get('/reports/{report}',[ReportController::class,'show'])->name('reports.show');




        // Students export (Excel/PDF)
        Route::get('/students/export/excel', [StudentController::class, 'exportStudentsExcel'])
            ->name('students.export.excel');

        Route::get('/students/export/pdf', [StudentController::class, 'exportStudentsPdf'])
            ->name('students.export.pdf');


        Route::get('memorization/export/excel', [MemorizationController::class, 'exportExcel'])->name('memorization.export.excel');
        Route::get('memorization/export/pdf',   [MemorizationController::class, 'exportPdf'])->name('memorization.export.pdf');


    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class,'markAsRead'])->name('notifications.read');
Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class,'markAllAsRead'])->name('notifications.read_all');




        Route::get('/chat', [ChatConv::class, 'index'])->name('chat.index');
        Route::get('/chat/{conversation}', [ChatConv::class, 'show'])->name('chat.show');
        Route::post('/chat/{conversation}/messages', [ChatMsg::class, 'store'])->name('chat.messages.store');
        Route::post('/chat/{conversation}/read', [ChatMsg::class, 'markRead'])->name('chat.messages.read');
    });

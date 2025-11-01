<?php

use App\Events\TestPing;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\front\FrontController;
use App\Http\Controllers\Admin\CenterController;
use App\Http\Controllers\Admin\GroupsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\ChannelController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportsController;

use App\Http\Controllers\Admin\SignupToggleController;



use App\Http\Controllers\Admin\RevisionsController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Admin\AttendanceController;

use App\Http\Controllers\Admin\EnrollmentController;

use App\Http\Controllers\Admin\ChannelRequestApprovalController;

use App\Http\Controllers\Admin\EvaluationController;
use App\Http\Controllers\Teacher\RevisionController;

use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Admin\MemorizationsController;
use App\Http\Controllers\Teacher\MemorizationController;
use App\Http\Controllers\Chat\MessageController as ChatMsg;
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


Route::prefix(LaravelLocalization::setLocale())->middleware('auth', 'is_admin')->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('users', UsersController::class);
        Route::resource('enrollments', EnrollmentController::class);
        Route::resource('attendances', AttendanceController::class);
        Route::resource('memorizations', MemorizationsController::class);
        Route::resource('revisions', RevisionsController::class);
        Route::resource('evaluation', EvaluationController::class);
        Route::resource('reports', ReportsController::class);
        Route::get('centers/groups/{id}',[EnrollmentController::class,'getGroup']);



  Route::post('/signup/open',  [SignupToggleController::class, 'open'])->name('signup.open');
        Route::post('/signup/close', [SignupToggleController::class, 'close'])->name('signup.close');



        Route::get('reports', [\App\Http\Controllers\Admin\ReportsController::class,'index'])->name('reports.index');
Route::patch('reports/{report}/approve', [\App\Http\Controllers\Admin\ReportsController::class,'approve'])->name('reports.approve');
Route::patch('reports/{report}/reject',  [\App\Http\Controllers\Admin\ReportsController::class,'reject'])->name('reports.reject');
Route::get('reports/export/{format}', [\App\Http\Controllers\Admin\ReportsController::class,'export'])->name('reports.export');





        Route::resource('channel' , ChannelController::class);



Route::get('channel-requests', [ChannelRequestApprovalController::class,'index'])->name('channel_requests.index');
Route::get('channel-requests/{request}', [ChannelRequestApprovalController::class,'show'])->name('channel_requests.show');
Route::post('channel-requests/{request}/approve', [ChannelRequestApprovalController::class,'approve'])->name('channel_requests.approve');
Route::post('channel-requests/{request}/reject',  [ChannelRequestApprovalController::class,'reject'])->name('channel_requests.reject');





           Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read_all');


        Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
        Route::post('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');



          Route::resource('news', NewsController::class)->except(['show']);
    Route::patch('news/{news}/toggle-publish', [NewsController::class,'togglePublish'])->name('news.toggle-publish');
    Route::patch('news/{news}/toggle-pin', [NewsController::class,'togglePin'])->name('news.toggle-pin');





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
// --------------------------------------------------------------------------
    // الترشيحات المميزة (للمراجعة/الاعتماد/النشر/الرفض)
    Route::get('featured-nominations', [App\Http\Controllers\Admin\FeaturedApprovalController::class, 'index'])
        ->name('featured_nominations.index');

    Route::post('featured-nominations/{id}/publish', [App\Http\Controllers\Admin\FeaturedApprovalController::class, 'publish'])
        ->name('featured_nominations.publish');

    Route::delete('featured-nominations/{id}', [App\Http\Controllers\Admin\FeaturedApprovalController::class, 'destroy'])
        ->name('featured_nominations.destroy');


    Route::get('/remote-session' , [AdminController::class , 'remoteSession'])->name('admin.remoteSession');



// --------------------------------------------------------------------------



Route::get('/chat', [ChatConv::class, 'index'])->name('chat.index');
Route::get('/chat/{conversation}', [ChatConv::class, 'show'])->name('chat.show');
Route::post('/chat/{conversation}/messages', [ChatMsg::class, 'store'])->name('chat.messages.store');
Route::post('/chat/{conversation}/read', [ChatMsg::class, 'markRead'])->name('chat.messages.read');
});

























    Route::get('/ping', function () {
    event(new TestPing(auth()->id()));
    return "Ping event fired!";
})->middleware('auth');
});




<?php

namespace App\Providers;

use App\Models\Conversation;
use Illuminate\Support\Facades\View;
use App\Models\ConversationParticipant;
use Illuminate\Support\ServiceProvider;
use App\Models\Notification;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('teacher.*', function ($view) {
        $teacher = auth()->user(); // أو أي طريقة لجلب بيانات المدرس
        $view->with('teacher', $teacher);
    });

 View::composer('admin.*', function ($view) {
    $admin = auth()->user(); // نفس web guard
    $adminNotifList = collect();
    $unreadAdmin = 0;

    // لو الصفحة فعلاً لوحة أدمن والمستخدم role=admin
    if ($admin && ($admin->role ?? null) === 'admin') {
        $adminNotifList = Notification::where('user_id', $admin->id)
            ->latest()->limit(10)->get();
        $unreadAdmin = Notification::where('user_id', $admin->id)
            ->where('read', false)->count();
    }

    $view->with(compact('admin', 'adminNotifList', 'unreadAdmin'));
});


View::composer('supervisor.*', function ($view) {
    $supervisor = auth()->user(); // نفس web guard
    $supervisorNotifList = collect();
    $unreadSupervisor = 0;

    if ($supervisor) {
        $supervisorNotifList = Notification::where('user_id', $supervisor->id)
            ->latest()->limit(10)->get();          // آخر 10
        $unreadSupervisor = Notification::where('user_id', $supervisor->id)
            ->where('read', false)->count();       // غير المقروء
    }

    $view->with(compact('supervisor', 'supervisorNotifList', 'unreadSupervisor'));
});



View::composer('teacher.*', function ($view) {
    $teacher = auth()->user();

    $teacherNotifList = collect();
    $unreadTeacher    = 0;

    if ($teacher) {
        $teacherNotifList = Notification::where('user_id', $teacher->id)
            ->latest()->limit(10)->get();

        // مهم: استخدم 0/1 صريحين
        $unreadTeacher = Notification::where('user_id', $teacher->id)
            ->where('read', 0)->count();
    }

    $view->with(compact('teacher','teacherNotifList','unreadTeacher'));
});


      View::composer('student.*' ,function($view){
        $student=auth()->user();
        $view->with('student' ,$student);
    });



       View::composer('student.partials.navbar', function ($view) {
        $user = auth()->user();
        $notifList = collect();
        $unreadNotifications = 0;

        if ($user) {
            $notifList = Notification::where('user_id', $user->id)
                ->latest()->limit(10)->get();                 // آخر 10
            $unreadNotifications = Notification::where('user_id', $user->id)
                ->where('read', false)->count();
        }

        $view->with(compact('notifList','unreadNotifications'));
    });



      View::composer('student.*' ,function($view){

    $convs = Conversation::forUser(auth()->id())
        ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
        ->latest()
        ->get();

        $view->with('convs' ,$convs);
    });








     View::composer('*', function ($view) {
        if (!auth()->check()) return;
      $unread = ConversationParticipant::query()
    ->where('conversation_participants.user_id', auth()->id())
    ->leftJoin('messages', 'messages.conversation_id', '=', 'conversation_participants.conversation_id')
    ->where(function ($q) {
        $q->whereColumn('messages.created_at', '>', 'conversation_participants.last_read_at')
          ->orWhereNull('conversation_participants.last_read_at');
    })
    ->count('messages.id');

        $view->with('chat_unread', $unread);
    });


    }







}

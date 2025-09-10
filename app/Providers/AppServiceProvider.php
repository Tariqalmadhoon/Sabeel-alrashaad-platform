<?php

namespace App\Providers;

use App\Models\Conversation;
use Illuminate\Support\Facades\View;
use App\Models\ConversationParticipant;
use Illuminate\Support\ServiceProvider;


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

    View::composer('admin.*' , function($view){
        $admin=auth()->user();
        $view->with('admin',$admin);
    });


    View::composer('supervisor.*' ,function($view){
        $supervisor=auth()->user();
        $view->with('supervisor' ,$supervisor);
    });


      View::composer('student.*' ,function($view){
        $student=auth()->user();
        $view->with('student' ,$student);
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

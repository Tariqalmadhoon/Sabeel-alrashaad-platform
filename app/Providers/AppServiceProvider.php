<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;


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



    }





}

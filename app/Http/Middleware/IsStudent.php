<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsStudent
{
    public function handle(Request $request, Closure $next)
    {
        // تحقق مما إذا كان المستخدم هو طالب
        if (!auth()->user() || auth()->user()->role !== 'student') {
            return redirect('/login');  // أو إعادة توجيه إلى صفحة أخرى إذا لم يكن الطالب
        }

        return $next($request);
    }
}

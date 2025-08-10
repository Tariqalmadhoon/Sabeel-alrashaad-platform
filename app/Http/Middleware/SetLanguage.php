<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Setting;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SetLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. محاولة الحصول على اللغة من الكوكيز (إذا كانت موجودة)
        $lang = Cookie::get('lang', null);

        // 2. إذا لم تكن اللغة موجودة في الكوكيز، نحصل عليها من قاعدة البيانات
        if (!$lang) {
            $lang = Setting::get('default_lang', 'ar'); // القيمة الافتراضية هي 'ar' إذا لم يتم ضبطها
            // حفظ اللغة في الكوكيز لتظل مفعلة في الجلسات القادمة
            Cookie::queue('lang', $lang, 60 * 24 * 365); // حفظ اللغة لمدة سنة
        }

        // 3. تعيين اللغة في LaravelLocalization
        LaravelLocalization::setLocale($lang);

        // 4. متابعة الطلب
        return $next($request);
    }
}

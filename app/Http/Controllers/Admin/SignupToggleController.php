<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SignupToggleController extends Controller
{
    public function open(Request $request)
    {
        $minutes = (int) $request->input('minutes', 120);
        $until   = Carbon::now()->addMinutes($minutes);

        Setting::updateOrCreate(['key' => 'signup_open'],       ['value' => 1]);
        Setting::updateOrCreate(['key' => 'signup_open_until'], ['value' => $until->toDateTimeString()]);

        return back()->with('success', 'تم فتح التسجيل حتى '.$until->format('Y-m-d H:i'));
    }

    public function close()
    {
        Setting::updateOrCreate(['key' => 'signup_open'],       ['value' => 0]);
        Setting::updateOrCreate(['key' => 'signup_open_until'], ['value' => null]);

        return back()->with('success', 'تم إغلاق التسجيل.');
    }
}

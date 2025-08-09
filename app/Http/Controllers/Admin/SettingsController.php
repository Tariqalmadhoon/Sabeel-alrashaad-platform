<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;

class SettingsController extends Controller
{
    public function index()
    {
        // استدعاء الإعدادات وحفظها في مصفوفة key => value
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

public function update(Request $request)
{
    $data = $request->except('_token');

    foreach ($data as $key => $value) {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    // تحديث الكوكيز مع اللغة الجديدة
    Cookie::queue('lang', $data['default_lang'], 60 * 24 * 365); // تحديث الكوكيز لمدة سنة

    return back()->with('success', 'تم حفظ الإعدادات بنجاح');
}
}

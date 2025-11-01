<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {

        $request->validate([
            'site_name'           => 'nullable|string|max:120',
            'default_lang'        => 'nullable|in:ar,en',
            'max_students_group'  => 'nullable|integer|min:1',
            'meeting_provider'    => 'nullable|in:zoom,jitsi,google',
            'signup_whatsapp'     => 'nullable|string|max:30',
            'site_logo'           => 'nullable|image|max:2048',
        ]);

        // شعار الموقع
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('logos', 'public');
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => $path]);
        }

        $keys = [
            'site_name',
            'default_lang',
            'max_students_group',
            'meeting_provider',
            'signup_whatsapp',
        ];

        foreach ($keys as $key) {
            if ($key === 'signup_whatsapp') {
                $wh = $request->input('signup_whatsapp');
                if (!is_null($wh)) {
                    $wh = preg_replace('/\s+|-/','', $wh);
                }
                Setting::updateOrCreate(['key' => 'signup_whatsapp'], ['value' => $wh]);
                continue;
            }
            if ($request->has($key)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
            }
        }

        if ($request->filled('default_lang')) {
            Cookie::queue('lang', $request->input('default_lang'), 60 * 24 * 365);
        }

        return back()->with('success', 'تم حفظ الإعدادات بنجاح');
    }
}

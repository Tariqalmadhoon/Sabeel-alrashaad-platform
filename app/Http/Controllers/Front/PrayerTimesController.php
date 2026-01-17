<?php

 namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PrayerTimesController extends Controller
{
    public function index(Request $req)
    {
        // إعدادات افتراضية (عدّلها أو ضعها في .env)
        $city    = $req->query('city',    env('PRAYER_DEFAULT_CITY', 'Gaza'));
        $country = $req->query('country', env('PRAYER_DEFAULT_COUNTRY', 'Palestine'));
        $method  = (int) $req->query('method', env('PRAYER_METHOD', 5));   // 5 = Egyptian
        $tz      = $req->query('tz', env('PRAYER_TIMEZONE', 'Asia/Gaza'));

        $lat = $req->query('lat');
        $lng = $req->query('lng');

        // مفتاح الكاش
        $cacheKey = $lat && $lng
            ? "pt:timings:$lat,$lng:$method:$tz:" . now()->format('Y-m-d')
            : "pt:bycity:$city,$country:$method:$tz:" . now()->format('Y-m-d');

        $payload = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($lat,$lng,$city,$country,$method,$tz) {
            if ($lat && $lng) {
                $url = 'https://api.aladhan.com/v1/timings';
                $res = Http::get($url, [
                    'latitude'       => $lat,
                    'longitude'      => $lng,
                    'method'         => $method,
                    'timezonestring' => $tz,
                ])->throw()->json();
            } else {
                $url = 'https://api.aladhan.com/v1/timingsByCity';
                $res = Http::get($url, [
                    'city'           => $city,
                    'country'        => $country,
                    'method'         => $method,
                    'timezonestring' => $tz,
                ])->throw()->json();
            }
            return $res['data'] ?? [];
        });

        // نظّف القيم "HH:MM" فقط
        $T = $payload['timings'] ?? [];
        $pick = fn($k) => isset($T[$k]) ? substr($T[$k], 0, 5) : null;

        return response()->json([
            'date'    => $payload['date'] ?? [],
            'meta'    => $payload['meta'] ?? [],
            'timings' => [
                'fajr'    => $pick('Fajr'),
                'sunrise' => $pick('Sunrise'),
                'dhuhr'   => $pick('Dhuhr'),
                'asr'     => $pick('Asr'),
                'maghrib' => $pick('Maghrib'),
                'isha'    => $pick('Isha'),
            ],
            'source'  => 'aladhan',
        ]);
    }
    public function downloadPdf(Request $req)
    {
        $city    = $req->query('city',    env('PRAYER_DEFAULT_CITY', 'Gaza'));
        $country = $req->query('country', env('PRAYER_DEFAULT_COUNTRY', 'Palestine'));
        $method  = (int) $req->query('method', env('PRAYER_METHOD', 5));
        $tz      = $req->query('tz', env('PRAYER_TIMEZONE', 'Asia/Gaza'));
        
        // Month and Year
        $month = $req->query('month', date('m'));
        $year  = $req->query('year', date('Y'));

        $cacheKey = "pt:calendar:$city,$country:$method:$tz:$month:$year";

        $data = Cache::remember($cacheKey, now()->addDay(), function () use ($city, $country, $method, $tz, $month, $year) {
            $url = 'https://api.aladhan.com/v1/calendarByCity';
            $res = Http::get($url, [
                'city'           => $city,
                'country'        => $country,
                'method'         => $method,
                'month'          => $month,
                'year'           => $year,
                'timezonestring' => $tz,
            ])->throw()->json();
            return $res['data'] ?? [];
        });

        $pdfData = [
            'city'    => $city,
            'country' => $country,
            'month'   => $month,
            'year'    => $year,
            'days'    => $data,
            'title'   => 'روزنامة أوقات الصلاة المعدّة من سبيل الرشاد'
        ];

        // Assuming 'PDF' alias is registered for niklasravnsborg/laravel-pdf
        // If not, we might need to use \PDF or the facade full class
        $pdf = \PDF::loadView('prayer_times.pdf_template', $pdfData);
        
        return $pdf->stream("prayer-times-$month-$year.pdf");
    }
}

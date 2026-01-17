<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
            background-color: #fff;
        }
        body {
            font-family: 'Amiri', 'Tajawal', sans-serif; /* Ensure fonts are available or use default */
            margin: 0;
            padding: 20px;
            direction: rtl;
            text-align: right;
            background: #fff;
        }
        .container {
            border: 4px double #10b981; /* Emerald border */
            padding: 20px;
            height: 95vh;
            position: relative;
            background-image: url('{{ public_path("front/img/pattern.png") }}'); /* Optional pattern */
            background-size: cover;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #10b981;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #047857;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #064e3b;
            margin: 5px 0 0;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #d1fae5;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #10b981;
            color: #fff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f0fdf4;
        }
        .footer {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        .qr-code {
            position: absolute;
            bottom: 10px;
            left: 10px;
            width: 60px;
            height: 60px;
        }
        /* Islamic Arch Decoration */
        .arch {
            text-align: center;
            margin-bottom: 10px;
        }
        .arch img {
            width: 100px;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="arch">
                <!-- Placeholder for Islamic Arch or Logo -->
                <span style="font-size: 40px; color: #10b981;">﷽</span>
            </div>
            <h1>{{ $title }}</h1>
            <p>المدينة: {{ $city }}، {{ $country }} | شهر: {{ $month }} / {{ $year }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>اليوم</th>
                    <th>التاريخ الميلادي</th>
                    <th>التاريخ الهجري</th>
                    <th>الفجر</th>
                    <th>الشروق</th>
                    <th>الظهر</th>
                    <th>العصر</th>
                    <th>المغرب</th>
                    <th>العشاء</th>
                </tr>
            </thead>
            <tbody>
                @foreach($days as $day)
                    @php
                        $t = $day['timings'];
                        $d = $day['date'];
                        $greg = $d['gregorian'];
                        $hijri = $d['hijri'];
                        // Clean times (remove (EEST) etc)
                        $clean = fn($v) => substr($v, 0, 5);
                    @endphp
                    <tr>
                        <td>{{ $hijri['weekday']['ar'] }}</td>
                        <td>{{ $greg['date'] }}</td>
                        <td>{{ $hijri['day'] }} {{ $hijri['month']['ar'] }}</td>
                        <td>{{ $clean($t['Fajr']) }}</td>
                        <td>{{ $clean($t['Sunrise']) }}</td>
                        <td>{{ $clean($t['Dhuhr']) }}</td>
                        <td>{{ $clean($t['Asr']) }}</td>
                        <td>{{ $clean($t['Maghrib']) }}</td>
                        <td>{{ $clean($t['Isha']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>ملاحظة: هذه الأوقات تقريبية وقد تختلف قليلاً حسب الموقع الدقيق.</p>
            <p>سبيل الرشاد - منصة لإدارة أنشطة تحفيظ القرآن الكريم</p>
            <!-- QR Code Placeholder -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/') }}" class="qr-code" alt="QR">
        </div>
    </div>
</body>
</html>

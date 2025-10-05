<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رسالة تواصل جديدة</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
            direction: rtl;
            text-align: right;
        }
        .container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            color: #169e51;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .info {
            margin: 10px 0;
        }
        .info strong {
            color: #333;
        }
        .message {
            margin-top: 15px;
            padding: 15px;
            background: #f4f4f4;
            border-radius: 5px;
            line-height: 1.6;
        }
        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📩 رسالة تواصل جديدة من الموقع</h2>

        <div class="info"><strong>الاسم:</strong> {{ $data['name'] }}</div>
        <div class="info"><strong>البريد الإلكتروني:</strong> {{ $data['email'] }}</div>
        <div class="info"><strong>رقم الجوال:</strong> {{ $data['phone'] }}</div>

        <div class="message">
            {{ $data['message'] }}
        </div>

        <div class="footer">
            مع تحياتنا،<br>
            فريق سبيل الرشاد
        </div>
    </div>
</body>
</html>

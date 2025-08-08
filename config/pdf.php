<?php

return [
    'mode' => 'utf-8',
    'format' => 'A4-L',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 10,
    'margin_bottom' => 10,

    'autoScriptToLang' => true,
    'autoLangToFont'   => true,

    'font_path' => public_path('fonts/'),
    'font_data' => [
        // استخدم Noto Naskh (أو غيّر الاسم لو تبي Cairo)
        'naskh' => [
            'R' => 'NotoNaskhArabic-Regular.ttf',
            'B' => 'NotoNaskhArabic-Regular.ttf', // أو NotoNaskhArabic-Bold.ttf لو موجود فعلاً
        ],
    ],

    // لا تكرار هنا، خط افتراضي واحد فقط:
    'default_font' => 'naskh',
];

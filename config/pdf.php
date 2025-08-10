<?php

return [
  'mode' => 'utf-8',
  'format' => 'A4',
  'orientation' => 'P',
  'default_font' => 'amiri',
  'autoScriptToLang' => true,
  'autoLangToFont'   => true,
  'custom_font_path' => public_path('fonts/'),
  'custom_font_data' => [
    'amiri' => ['R' => 'Amiri-Regular.ttf', 'B' => 'Amiri-Bold.ttf'],
  ],
];

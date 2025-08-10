<?php

namespace App\Exports;

use App\Models\Center;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CentersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Center::with('supervisor:id,name')
            ->get()
            ->map(function ($c) {
                return [
                    'الرقم'            => $c->id,
                    'الاسم'            => $c->name,
                    'المشرف'           => optional($c->supervisor)->name ?? 'لا يوجد مشرف',
                    'الموقع'           => $c->location,
                    'الوصف'            => $c->description,
                    'رقم التواصل'      => $c->contact_phone,
                    'البريد الإلكتروني' => $c->contact_email,
                    'الافتتاح'         => $c->opening_time,
                    'الإغلاق'          => $c->closing_time,
                    'أنشئ في'          => optional($c->created_at)->format('Y-m-d H:i'),
                    'آخر تحديث'        => optional($c->updated_at)->diffForHumans(),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'الاسم',
            'المشرف',
            'الموقع',
            'الوصف',
            'رقم التواصل',
            'البريد الإلكتروني',
            'الافتتاح',
            'الإغلاق',
            'أنشئ في',
            'آخر تحديث',
        ];
    }
}

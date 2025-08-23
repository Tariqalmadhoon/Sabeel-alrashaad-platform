<?php

namespace App\Exports;

use App\Models\Center;
use App\Models\Memorization;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MemorizationsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Memorization::with(['student:id,name', 'teacher:id,name'])
            ->get()
            ->map(function ($m) {
                return [
                    'الرقم'          => $m->id,
                    'اسم الطالب'    => optional($m->student)->name,
                    'اسم المعلم'       => optional($m->teacher)->name,
                    'السورة'           => $m->surah,
                    'من اية'            => $m->from_verse,
                    'الى اية '      => $m->to_verse,
                    'الحالة ' => $m->status,
                    'التقييم'         => $m->evaluation,
                    'الملاحظات'          => $m->notes,
                    'التاريخ' => $m->date,
                    'أنشئ في'          => optional($m->created_at)->format('Y-m-d H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'اسم المعلم',
            'السورة',
            'من اية',
            'الى اية ',
            'الحالة ',
            'التقييم',
            'الملاحظات',
            'التاريخ',
            'أنشئ في',

        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Group;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GroupsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Group::with(['center:id,name','teacher:id,name'])
            ->get()
            ->map(function ($g) {
                return [
                    'الرقم'       => $g->id,
                    'اسم المجموعة'=> $g->name,
                    'المركز'      => optional($g->center)->name,
                    'المعلم'      => optional($g->teacher)->name,
                    'المستوى'     => $g->level,
                    'وقت البدء'   => $g->start_time,
                    'وقت الانتهاء'=> $g->end_time,
                    'الأيام'      => $g->days,
                    'أُنشئت في'   => optional($g->created_at)->format('Y-m-d H:i'),
                    'آخر تعديل'   => optional($g->updated_at)->diffForHumans(),
                ];
            });
    }

    public function headings(): array
    {
        return ['الرقم','اسم المجموعة','المركز','المعلم','المستوى','وقت البدء','وقت الانتهاء','الأيام','أُنشئت في','آخر تعديل'];
    }
}

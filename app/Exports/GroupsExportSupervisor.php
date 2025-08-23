<?php

namespace App\Exports;

use App\Models\Group;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GroupsExportSupervisor implements FromCollection, WithHeadings
{
    protected $groups;

    // تزويد الكلاس بالمجموعات التي يجب تصديرها
    public function __construct($groups)
    {
        $this->groups = $groups;
    }

    // استرجاع المجموعات من الكائن
    public function collection()
    {
        // تحويل المجموعات إلى صفوف بحيث يمكن تصديرها بسهولة
        return $this->groups->map(function ($group) {
            return [
                $group->name, // الاسم
                $group->center->name, // المركز
                $group->teacher->name, // المعلم
                $group->level, // المستوى
                $group->start_time, // وقت البدء
                $group->end_time, // وقت الانتهاء
                $group->days, // الأيام
                $group->created_at->format('Y-m-d H:i:s'), // تاريخ الإنشاء
            ];
        });
    }

    // إضافة العناوين
    public function headings(): array
    {
        return [
            'اسم المجموعة',
            'اسم المركز',
            'اسم المعلم',
            'المستوى',
            'وقت البدء',
            'وقت الانتهاء',
            'الأيام',
            'تاريخ الإنشاء'
        ];
    }
}

<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private Collection $rows) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'ID', 'الاسم', 'البريد الإلكتروني', 'الهاتف',
            'الجنس', 'تاريخ الميلاد', 'المجموعة', 'تاريخ الالتحاق'
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->name,
            $row->email,
            $row->phone,
            $row->gender,
            optional($row->birth_date)?->format('Y-m-d') ?? $row->birth_date,
            $row->group_name,
            $row->enrollment_date,
        ];
    }
}

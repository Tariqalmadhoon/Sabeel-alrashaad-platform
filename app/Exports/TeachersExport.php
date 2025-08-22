<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class TeachersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        $centerId = Auth::user()->center_id ?? Auth::user()->center?->id;

        return User::query()
            ->select(['id','name','email','identity_number','phone','gender','birth_date'])
            ->where('role', 'teacher')   // أو 'محفظ' حسب عندك
            ->where('center_id', $centerId)
            ->orderBy('name');
    }

    public function headings(): array
    {
        return ['#','الاسم','البريد','رقم الهوية','الهاتف','الجنس','تاريخ الميلاد'];
    }

    public function map($u): array
    {
        return [
            $u->id,
            $u->name,
            $u->email,
            $u->identity_number,
            $u->phone,
            $u->gender === 'male' ? 'ذكر' : 'أنثى',
            $u->birth_date
                ? Carbon::parse($u->birth_date)->format('d/m/Y')
                : '—',
        ];
    }
}

<?php
namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TeachersPdfExport implements FromView
{
    public function view(): View
    {
        $centerId = Auth::user()->center_id ?? Auth::user()->center?->id;

        $teachers = User::select(['id','name','email','identity_number','phone','gender','birth_date'])
            ->where('role','teacher')   // أو 'محفظ'
            ->where('center_id',$centerId)
            ->orderBy('name')
            ->get();

        return view('exports.teachers_pdf', compact('teachers'));
    }
}

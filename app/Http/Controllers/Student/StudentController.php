<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Memorization;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
public function dashboard()
{
    $student = Auth::user();

     $memorization = Memorization::where('student_id', $student->id)
        ->latest('created_at')
        ->first();

    return view('student.dashboard', compact('student', 'memorization'));
}


public function progress()
{
    return view('student.progress');
}

}

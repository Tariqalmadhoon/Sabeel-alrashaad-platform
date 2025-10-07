<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RevisionController extends Controller
{
    public function index(){
        return view('student.revision.index');
    }
}

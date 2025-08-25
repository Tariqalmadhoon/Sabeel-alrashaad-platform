<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        return view('admin.index');
    }
     public function getTeachers(){
        $teachers=User::where('role','teacher')->get();
        return view('admin.teacher.index',compact('teachers'));
    }
}

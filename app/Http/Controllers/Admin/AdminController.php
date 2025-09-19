<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RemoteSession;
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


    public function remoteSession(){

        $remoteSession = RemoteSession::all();

        return view('admin.remoteSession.index' ,compact('remoteSession'));
    }
}

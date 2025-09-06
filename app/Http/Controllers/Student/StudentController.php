<?php

namespace App\Http\Controllers\Student;

use App\Models\Conversation;
use App\Models\Memorization;
use App\Models\RemoteSession;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
public function dashboard()
{
    $student = Auth::user();

     $memorization = Memorization::where('student_id', $student->id)
        ->latest('created_at')
        ->first();


    $convs = Conversation::forUser(auth()->id())
        ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
        ->latest()
        ->get();


    $sessions=RemoteSession::all();


    return view('student.dashboard', compact('student', 'memorization','convs','sessions'));
}


public function progress()
{
    return view('student.progress');
}

}

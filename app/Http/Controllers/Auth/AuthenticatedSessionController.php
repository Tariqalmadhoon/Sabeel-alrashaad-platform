<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(RouteServiceProvider::HOME);
    // }

    public function store(LoginRequest $request): RedirectResponse
{
    // $request->authenticate();

    // $request->session()->regenerate();

    // $user = Auth::user();

    // switch ($user->role) {
    //     case 'admin':
    //         return redirect()->intended('/admin');
    //     case 'teacher':
    //         return redirect()->intended('/admin');
    //     case 'supervisor':
    //         return redirect()->intended('/admin');
    //     case 'student':
    //         return redirect()->intended('/admin');
    //     default:
    //         return redirect()->intended('/'); // احتياطي
    // }


    $request->authenticate();

    $request->session()->regenerate();

    $user = Auth::user();

    if ($user->role == 'teacher') {
        return redirect('/teacher');
    } elseif ($user->role == 'admin') {
        return redirect('/admin');
    }  elseif ($user->role == 'supervisor') {
        return redirect('/supervisor');
    }

    elseif ($user->role == 'student') {
        return redirect('/');
    }

    return redirect('/login');
}


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

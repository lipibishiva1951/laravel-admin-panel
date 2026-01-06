<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
{
    return view('auth.login');
}


    /**
     * Handle an incoming authentication request.
     */
   public function store(Request $request)
    {
        // dd();
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

       
        if (! Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // 🔐 Redirect based on role
        if ($user->role === 'super_admin') {
            return redirect()->route('super.dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'driver') {
            return redirect()->route('driver.dashboard');
        }

        // fallback
        Auth::logout();
        return redirect('/login')->withErrors(['role' => 'Unauthorized role']);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

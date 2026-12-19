<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Display User Login page
    public function create(): View
    {
        return view('auth.login', ['loginType' => 'user']);
    }

    // Handle User Login
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        // Check whether User account is deactivated
        if (Auth::user()->hasRole('User') && !Auth::user()->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Your account has been deactivated.',
            ])->onlyInput('email');
        }
        if(!Auth::user()->hasRole('User')) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'These credentials are not valid for User Login.',
            ]);
        }
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    // Display Admin Login Page
    public function createAdmin(): View
    {
        return view('auth.login', ['loginType' => 'admin']);
    }
    
    // Handle Admin Login
    public function storeAdmin(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        if(!Auth::user()->hasRole('Admin')) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'These credentials are not valid for Admin Login.',
            ]);
        }
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    // Logout
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var array{email: string, name: string, password: string} **/
        /** Strict English Letters & Spaces Only. Use regex:/^[a-zA-Z\s]+$/ */
        /** Single Name (First or Last Name without spaces). Use (['required', 'alpha', 'max:50']) */
        /** Unicode-friendly regex pattern to allow letters from any language, spaces, hyphens, periods, and apostrophes 'regex:/^[\pL\s\-\'\.]+$/u' */
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,dns', 'max:255', 'unique:'.User::class],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'display_name' => ['required', 'alpha_num', 'min:2', 'max:50', 'unique:'.User::class],
            'date_of_birth' => ['required', 'date', 'before_or_equal:-16 years'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'terms_accepted' => ['required', 'accepted'],            
        ], [
            'name.regex' => 'Please enter a valid full name.',
            'email.lowercase' => 'Please enter a valid email address.',
            'password.confirmed' => 'The password confirmation does not match.',
            'date_of_birth.before_or_equal' => 'You must be at least 16 years old to join yummlog.',
            'display_name.alpha_num' => 'The display name may only contain letters and numbers.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'display_name' => $request->display_name,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'terms_accepted' => 1,
        ]);

        $user->assignRole('User');

        // Send verification email
        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}

<?php
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support - Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

public function store(Request $request)
{
    // Validate standard fields and the chosen role
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed'],
        'role' => ['required', 'string', 'in:student,owner,admin'],
    ]);

    // If they are trying to sign up as an Admin, intercept and check the OTP
    if ($request->role === 'admin') {
        if ($request->input('otp_code') !== '123K') {
            throw ValidationException::withMessages([
                'otp_code' => 'Unauthorized Admin Code. Registration blocked.',
            ]);
        }
    }

    // Create the user with their assigned role
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('home', absolute: false));
}
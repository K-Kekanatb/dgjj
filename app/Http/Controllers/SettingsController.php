<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /**
     * Show the settings page.
     */
    public function show()
    {
        return view('pozifynda.settings');
    }

    /**
     * Update user profile information.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        // Update user attributes individually since we're dealing with custom column names
        $user->full_name = $validated['full_name'];
        $user->email = $validated['email'];
        if ($request->filled('phone')) {
            $user->phone = $validated['phone'];
        }
        $user->save();

        return redirect()->route('settings')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password_hash)) {
            return back()
                ->withErrors(['current_password' => 'The provided password does not match our records.']);
        }

        // Update password
        $user->password_hash = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('settings')
            ->with('password_success', 'Password changed successfully!');
    }

    /**
     * Update user preferences.
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'language' => 'required|in:en,fr',
        ]);

        // Store preferences in session or a preferences table
        // For now, storing in session
        session(['user_language' => $validated['language']]);

        return redirect()->route('settings')
            ->with('success', 'Preferences updated successfully!');
    }
}

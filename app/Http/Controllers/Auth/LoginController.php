<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        // Check against a predefined admin password
        $adminPassword = env('ADMIN_PASSWORD', 'admin123');

        // Simple password comparison (not using Hash for static password)
        if ($request->password === $adminPassword) {
            // Get or create admin user
            $user = \App\Models\User::first();
            if (!$user) {
                $user = \App\Models\User::create([
                    'name' => 'Admin',
                    'email' => 'admin@formsystem.com',
                    'password' => Hash::make('password'),
                ]);
            }

            Auth::login($user);
            return redirect()->intended('/admin/forms');
        }

        return back()->withErrors([
            'password' => 'The provided password is incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
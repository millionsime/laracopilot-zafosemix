<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        $credentials = [
            [
                'email' => 'admin@business.com',
                'password' => 'admin123',
                'name' => 'Administrator',
                'role' => 'Admin'
            ],
            [
                'email' => 'manager@business.com',
                'password' => 'manager123',
                'name' => 'Manager',
                'role' => 'Manager'
            ],
            [
                'email' => 'supervisor@business.com',
                'password' => 'supervisor123',
                'name' => 'Supervisor',
                'role' => 'Supervisor'
            ]
        ];

        return view('admin.login', compact('credentials'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = [
            'admin@business.com' => [
                'password' => 'admin123',
                'name' => 'Administrator',
                'role' => 'Admin'
            ],
            'manager@business.com' => [
                'password' => 'manager123',
                'name' => 'Manager',
                'role' => 'Manager'
            ],
            'supervisor@business.com' => [
                'password' => 'supervisor123',
                'name' => 'Supervisor',
                'role' => 'Supervisor'
            ]
        ];

        if (isset($credentials[$validated['email']]) && $credentials[$validated['email']]['password'] === $validated['password']) {
            session([
                'admin_logged_in' => true,
                'admin_user' => $credentials[$validated['email']]['name'],
                'admin_email' => $validated['email'],
                'admin_role' => $credentials[$validated['email']]['role']
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user', 'admin_email', 'admin_role']);
        return redirect()->route('admin.login');
    }
}
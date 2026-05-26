<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        // Simple password check (in production use proper authentication)
        if ($request->password === env('ADMIN_PASSWORD', 'admin123')) {
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid password');
    }

    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('landing');
    }
}

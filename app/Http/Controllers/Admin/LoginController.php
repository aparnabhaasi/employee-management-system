<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials + ['role' => 'admin'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            Log::info('Admin logged in', [
                'admin_id' => Auth::guard('admin')->id(),
                'email' => $request->email,
                'login_time' => now()->toDateTimeString(),
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors(['email' => 'These details do not match an admin account.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}

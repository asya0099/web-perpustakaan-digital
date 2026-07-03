<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }

    public function login(Request $request)
    {
        // ... kode validasi email & password kamu sebelumnya ...

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // AMBIL USER YANG BARU LOGIN
            $user = Auth::user();

            // 1. CEK INTENDED URL (Apakah user dipaksa login saat klik detail buku?)
            if (session()->has('url.intended')) {
                return redirect()->intended();
            }

            // 2. JIKA LOGIN BIASA, ARAHKAN BERDASARKAN ROLE
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('user.dashboard');
        }
    }
}
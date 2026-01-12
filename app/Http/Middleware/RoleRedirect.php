<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ tambahkan ini

class RoleRedirect
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            switch (Auth::user()->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'pembimbing':
                    return redirect()->route('pembimbing.dashboard');
                case 'peserta':
                    return redirect()->route('peserta.dashboard');
            }
        }

        return $next($request);
    }
}

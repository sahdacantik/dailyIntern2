<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsPeserta
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'peserta') {
            return $next($request);
        }

        return redirect('/'); // kalau bukan peserta bisa diarahkan ke login atau halaman lain
    }
}

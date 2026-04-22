<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // WAJIB TAMBAHKAN INI

class AdminMiddleware
{
   public function handle(Request $request, Closure $next)
{
    // Cek apakah sudah login DAN rolenya admin
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $next($request);
    }

    // Jika sudah login tapi BUKAN admin, lempar ke halaman depan (/)
    if (Auth::check()) {
        return redirect('/')->with('error', 'Anda bukan admin.');
    }

    // Jika belum login sama sekali, baru lempar ke login
    return redirect()->route('login');
}
}
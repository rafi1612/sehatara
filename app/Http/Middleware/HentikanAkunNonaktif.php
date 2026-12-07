<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Akun yang dinonaktifkan pemiliknya langsung keluar di perangkat mana pun.
// Pemilik bisa mengaktifkannya kembali dengan masuk lagi (lihat AuthController::masuk).
class HentikanAkunNonaktif
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();

        if ($u && $u->nonaktif_at !== null && ! $request->routeIs('masuk*', 'daftar*', 'masuk.google*')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('masuk')->with('success', 'Akun Anda sedang nonaktif. Masuk kembali untuk mengaktifkannya.');
        }

        return $next($request);
    }
}

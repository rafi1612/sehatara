<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Membatasi Panel Admin ke akun admin.
// Tamu dan akun non-admin dikirim ke halaman Masuk Admin, dengan penjelasan yang jelas.
class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.masuk');
        }

        if (! $user->isAdmin()) {
            return redirect()
                ->route('admin.masuk')
                ->with('error', 'Halaman ini hanya untuk admin. Anda sedang masuk sebagai '.$user->namaPeran().'. Masuk dengan akun admin untuk melanjutkan.');
        }

        return $next($request);
    }
}

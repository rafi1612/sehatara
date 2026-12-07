<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Setiap portal punya cookie sesinya sendiri, dibatasi ke path portalnya.
//   pasien : sehatku-session         path /          (situs umum dan akun pasien)
//   staf   : sehatku-staf-session    path /staf
//   admin  : sehatku-admin-session   path /admin
//
// Tanpa ini, di satu host yang sama (mis. 127.0.0.1:8000) login pasien di satu tab
// menimpa sesi dokter atau admin di tab lain. Dengan ini ketiganya bisa masuk bersamaan.
// Harus dijalankan sebelum StartSession, karena StartSession membaca nama cookie dari konfigurasi.
class SesiPerPortal
{
    public function handle(Request $request, Closure $next)
    {
        $portal = match (true) {
            $request->is('staf', 'staf/*') => 'staf',
            $request->is('admin', 'admin/*') => 'admin',
            default => null,
        };

        if ($portal !== null) {
            config([
                'session.cookie' => "sehatku-{$portal}-session",
                'session.path' => "/{$portal}",
            ]);
        }

        return $next($request);
    }
}

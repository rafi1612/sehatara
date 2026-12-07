<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Membatasi halaman ke peran tertentu, misalnya: middleware('peran:dokter').
class EnsurePeran
{
    public function handle(Request $request, Closure $next, string ...$peran)
    {
        $user = $request->user();

        if (! $user) {
            // Halaman staf diarahkan ke Portal Staf; halaman pasien ke halaman Masuk pasien.
            $adalahStaf = array_intersect($peran, ['dokter', 'apoteker', 'petugas']) !== [];

            return redirect()->guest(route($adalahStaf ? 'staf.masuk' : 'masuk'));
        }

        if (! in_array($user->role, $peran, true)) {
            return redirect()->to($user->beranda())->with('error', 'Halaman itu tidak tersedia untuk akun Anda.');
        }

        if ($user->role === 'dokter' && ! $user->doctor_id) {
            abort(403, 'Akun dokter belum dihubungkan dengan profil dokter. Hubungi admin.');
        }

        return $next($request);
    }
}

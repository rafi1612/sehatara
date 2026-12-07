<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

// Membatasi portal ke alamat IP atau rentang CIDR tertentu, misalnya jaringan internal klinik.
// Pemakaian di rute: middleware('jaringan:admin') atau middleware('jaringan:staf').
// Daftar IP kosong di config/sehatku.php berarti tidak dibatasi.
class EnsureIzinJaringan
{
    public function handle(Request $request, Closure $next, string $portal)
    {
        $daftar = (array) config("sehatku.portal.izin_ip.{$portal}", []);

        if ($daftar !== [] && ! IpUtils::checkIp((string) $request->ip(), $daftar)) {
            abort(403, 'Portal ini hanya bisa diakses dari jaringan yang diizinkan.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\KunjunganSitus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

// Mencatat setiap halaman situs yang berhasil dibuka: pengguna (atau tamu), IP, halaman, dan waktu.
// Yang dilewati: permintaan AJAX/JSON (mis. dasbor yang diperbarui tiap 3 detik), redirect, halaman gagal,
// dan unduhan non-HTML. Pencatatan gagal tidak boleh menghentikan halaman.
class CatatKunjungan
{
    // Rute yang diminta berulang oleh halaman lain. Tidak perlu dicatat sebagai kunjungan.
    private const LEWATI = [
        'admin.dashboard.data',
        'admin.dashboard.laporan',
        'admin.operasional.qr.data',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->bolehDicatat($request, $response)) {
            $this->simpan($request);
        }

        return $response;
    }

    private function bolehDicatat(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->expectsJson() || $request->ajax()) {
            return false;
        }
        if ($response->getStatusCode() !== 200 || ! $request->route()) {
            return false;
        }
        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }

        $rute = (string) $request->route()->getName();

        return ! in_array($rute, self::LEWATI, true) && ! Str::startsWith($rute, 'admin.kunjungan.');
    }

    private function simpan(Request $request): void
    {
        if (! Schema::hasTable('kunjungan_situs')) {
            return;
        }

        try {
            $pengguna = $request->user();

            KunjunganSitus::create([
                'user_id' => $pengguna?->id,
                'peran' => $pengguna?->role ?? 'tamu',
                'ip_address' => (string) $request->ip(),
                'metode' => $request->method(),
                'path' => '/'.ltrim((string) $request->route()->uri(), '/'),
                'nama_rute' => $request->route()->getName(),
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
                'dikunjungi_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::warning('Catatan kunjungan gagal disimpan.', ['pesan' => $e->getMessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KunjunganSitus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

// Riwayat kunjungan situs dan pengunjung aktif untuk admin.
class KunjunganController extends Controller
{
    // Jendela waktu untuk menganggap seseorang "aktif".
    private const AKTIF_MENIT = 5;

    public function index(Request $request)
    {
        if (! Schema::hasTable('kunjungan_situs')) {
            return view('admin.kunjungan.belum-siap');
        }

        $filter = $request->validate([
            'ip' => ['nullable', 'string', 'max:45'],
            'pengguna' => ['nullable', 'string', 'max:120'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $kueri = KunjunganSitus::query()->with('user:id,name,email')->latest('dikunjungi_at');

        if (! empty($filter['ip'])) {
            $kueri->where('ip_address', 'like', '%'.$filter['ip'].'%');
        }
        if (! empty($filter['pengguna'])) {
            $cari = '%'.$filter['pengguna'].'%';
            $kueri->whereHas('user', fn ($q) => $q->where('name', 'like', $cari)->orWhere('email', 'like', $cari));
        }
        if (! empty($filter['tanggal'])) {
            $kueri->whereDate('dikunjungi_at', $filter['tanggal']);
        }

        $hariIni = KunjunganSitus::query()->whereDate('dikunjungi_at', today());

        return view('admin.kunjungan.index', [
            'kunjungan' => $kueri->paginate(50)->withQueryString(),
            'filter' => $filter,
            'ringkas' => [
                'hari_ini' => (clone $hariIni)->count(),
                'ip_hari_ini' => (clone $hariIni)->distinct()->count('ip_address'),
                'pengguna_hari_ini' => (clone $hariIni)->whereNotNull('user_id')->distinct()->count('user_id'),
            ],
        ]);
    }

    // Halaman pengunjung aktif. Isinya diperbarui lewat aktifData().
    public function aktif()
    {
        if (! Schema::hasTable('kunjungan_situs')) {
            return view('admin.kunjungan.belum-siap');
        }

        return view('admin.kunjungan.aktif', [
            'dataUrl' => route('admin.kunjungan.aktif.data'),
        ]);
    }

    // Dipanggil tiap 5 detik. Satu baris per pasangan pengguna/tamu dan alamat IP, berisi kunjungan terakhir.
    public function aktifData(): JsonResponse
    {
        if (! Schema::hasTable('kunjungan_situs')) {
            return response()->json([
                'waktu_server' => now()->format('H:i:s'), 'jumlah' => 0, 'data' => [],
                'pesan' => 'Tabel kunjungan belum dibuat. Jalankan migrasi.',
            ])->header('Cache-Control', 'no-store');
        }

        $baris = KunjunganSitus::query()
            ->with('user:id,name,email')
            ->where('dikunjungi_at', '>=', now()->subMinutes(self::AKTIF_MENIT))
            ->latest('dikunjungi_at')
            ->limit(1000)
            ->get()
            ->unique(fn (KunjunganSitus $k) => ($k->user_id ?? 'tamu').'|'.$k->ip_address)
            ->values();

        return response()->json([
            'waktu_server' => now()->format('H:i:s'),
            'jumlah' => $baris->count(),
            'data' => $baris->map(fn (KunjunganSitus $k) => [
                'ip' => $k->ip_address,
                'nama' => $k->user?->name ?? ($k->peran === 'tamu' ? 'Tamu' : 'Akun sudah dihapus'),
                'email' => $k->user?->email,
                'peran' => $k->peran,
                'halaman' => $k->path,
                'rute' => $k->nama_rute,
                'terakhir' => $k->dikunjungi_at->format('H:i:s'),
                'perangkat' => Str::limit((string) $k->user_agent, 60),
            ])->all(),
        ])->header('Cache-Control', 'no-store');
    }
}

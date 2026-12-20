<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KunjunganSitus;
use Illuminate\Http\Request;

// Riwayat kunjungan situs untuk admin. Bisa difilter per alamat IP, per pengguna, atau per tanggal.
class KunjunganController extends Controller
{
    public function index(Request $request)
    {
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
}

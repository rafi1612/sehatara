<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\JenisDokter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Mengatur "jenis dokter" (kartu di halaman Pilih jenis dokter) beserta bidang keahlian di dalamnya.
class JenisDokterController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.jenis-dokter.index', [
            'items' => JenisDokter::with('bidang')->orderBy('urutan')->orderBy('nama')->get(),
            'jumlahDokter' => Doctor::selectRaw('bidang, count(*) as n')->groupBy('bidang')->pluck('n', 'bidang'),
        ]);
    }

    public function create()
    {
        return view('admin.jenis-dokter.form', ['item' => new JenisDokter(['ikon' => 'stethoscope', 'urutan' => 0, 'aktif' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['nama'], JenisDokter::class);

        $jenis = JenisDokter::create($data);

        return redirect()->route('admin.bidang-dokter.create', ['jenis' => $jenis->id])
            ->with('success', 'Jenis dokter "'.$jenis->nama.'" ditambahkan. Tambahkan bidang keahlian pertamanya di bawah ini.');
    }

    public function edit(JenisDokter $jenisDokter)
    {
        return view('admin.jenis-dokter.form', ['item' => $jenisDokter]);
    }

    public function update(Request $request, JenisDokter $jenisDokter)
    {
        // Slug tidak diubah agar tautan dan data yang sudah ada tetap terhubung.
        $jenisDokter->update($this->validasi($request));

        return redirect()->route('admin.jenis-dokter.index')->with('success', 'Jenis dokter diperbarui.');
    }

    public function destroy(JenisDokter $jenisDokter)
    {
        $jumlah = $jenisDokter->bidang()->count();
        if ($jumlah > 0) {
            return redirect()->route('admin.jenis-dokter.index')
                ->with('error', "Jenis ini masih punya {$jumlah} bidang. Hapus atau pindahkan bidangnya dulu.");
        }

        $jenisDokter->delete();

        return redirect()->route('admin.jenis-dokter.index')->with('success', 'Jenis dokter dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:40'],
            'deskripsi' => ['required', 'string', 'max:400'],
            'ikon' => ['required', Rule::in(array_keys(JenisDokter::IKON))],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['nama' => 'nama jenis', 'label' => 'label kartu', 'deskripsi' => 'deskripsi']);

        $data['urutan'] = $data['urutan'] ?? 0;
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}

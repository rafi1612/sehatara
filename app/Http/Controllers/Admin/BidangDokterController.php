<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\JenisDokter;
use Illuminate\Http\Request;

// Bidang keahlian di dalam satu jenis dokter. Daftar dan ringkasannya tampil di halaman Jenis Dokter.
class BidangDokterController extends Controller
{
    use HandlesImages;

    public function create(Request $request)
    {
        $item = new BidangDokter(['urutan' => 0, 'aktif' => true, 'jenis_dokter_id' => (int) $request->query('jenis')]);

        return view('admin.bidang-dokter.form', ['item' => $item, 'jenisList' => JenisDokter::orderBy('urutan')->orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['nama'], BidangDokter::class);

        BidangDokter::create($data);

        return redirect()->route('admin.jenis-dokter.index')->with('success', 'Bidang "'.$data['nama'].'" ditambahkan dan langsung tampil di halaman Pilih jenis dokter.');
    }

    public function edit(BidangDokter $bidangDokter)
    {
        return view('admin.bidang-dokter.form', ['item' => $bidangDokter, 'jenisList' => JenisDokter::orderBy('urutan')->orderBy('nama')->get()]);
    }

    public function update(Request $request, BidangDokter $bidangDokter)
    {
        // Slug tidak diubah karena dipakai di data dokter.
        $data = $this->validasi($request);
        if ($bidangDokter->bawaan()) {
            $data['aktif'] = true;
        }

        $bidangDokter->update($data);

        return redirect()->route('admin.jenis-dokter.index')->with('success', 'Bidang diperbarui.');
    }

    public function destroy(BidangDokter $bidangDokter)
    {
        if ($bidangDokter->bawaan()) {
            return redirect()->route('admin.jenis-dokter.index')->with('error', 'Bidang Dokter Umum adalah bawaan sistem dan tidak bisa dihapus.');
        }

        $jumlah = Doctor::where('bidang', $bidangDokter->slug)->count();
        if ($jumlah > 0) {
            return redirect()->route('admin.jenis-dokter.index')
                ->with('error', "Bidang ini masih dipakai {$jumlah} dokter. Pindahkan dokternya ke bidang lain dulu.");
        }

        $bidangDokter->delete();

        return redirect()->route('admin.jenis-dokter.index')->with('success', 'Bidang dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'jenis_dokter_id' => ['required', 'string', 'exists:jenis_dokter,id'],
            'nama' => ['required', 'string', 'max:80'],
            'contoh' => ['nullable', 'string', 'max:200'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['jenis_dokter_id' => 'jenis dokter', 'nama' => 'nama bidang', 'contoh' => 'contoh keluhan']);

        $data['urutan'] = $data['urutan'] ?? 0;
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}

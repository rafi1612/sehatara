<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

// Rekening bank, dompet digital, dan QRIS yang bisa dipilih pasien saat membayar dengan transfer.
class MetodeBayarController extends Controller
{
    public function index()
    {
        return view('admin.metode-bayar.index', [
            'items' => MetodeBayar::orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.metode-bayar.form', [
            'item' => new MetodeBayar(['jenis' => 'bank', 'aktif' => true, 'urutan' => (int) MetodeBayar::max('urutan') + 1]),
        ]);
    }

    public function store(Request $request)
    {
        $item = MetodeBayar::create($this->validasi($request));

        return redirect()->route('admin.metode-bayar.index')
            ->with('success', 'Metode "'.$item->nama.'" ditambahkan dan tampil di halaman pembayaran pasien.');
    }

    public function edit(MetodeBayar $metodeBayar)
    {
        return view('admin.metode-bayar.form', ['item' => $metodeBayar]);
    }

    public function update(Request $request, MetodeBayar $metodeBayar)
    {
        $metodeBayar->update($this->validasi($request, $metodeBayar));

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode "'.$metodeBayar->nama.'" diperbarui.');
    }

    public function destroy(MetodeBayar $metodeBayar)
    {
        $nama = $metodeBayar->nama;
        if ($metodeBayar->gambar) {
            Storage::disk('public')->delete($metodeBayar->gambar);
        }
        $metodeBayar->delete();

        return redirect()->route('admin.metode-bayar.index')
            ->with('success', 'Metode "'.$nama.'" dihapus. Riwayat pembayaran lama tetap menyimpan salinan rekeningnya.');
    }

    private function validasi(Request $request, ?MetodeBayar $item = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'jenis' => ['required', Rule::in(array_keys(MetodeBayar::JENIS))],
            'nomor' => ['required_if:jenis,bank,dompet', 'string', 'max:40'],
            'atas_nama' => ['nullable', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => \App\Support\Unggah::aturanGambar(1),
            'hapus_gambar' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Isi nama bank atau dompet, misalnya BCA.',
            'nomor.required_if' => 'Nomor rekening atau nomor dompet wajib diisi.',
        ]);

        $fileGambar = $request->file('gambar');
        unset($data['gambar'], $data['hapus_gambar']);
        $data['aktif'] = $request->boolean('aktif');

        // Gambar QRIS diganti atau dihapus. File lama dibuang dari disk.
        if ($fileGambar || $request->boolean('hapus_gambar')) {
            $lama = $item?->gambar;
            if ($lama) {
                Storage::disk('public')->delete($lama);
            }
            $data['gambar'] = $fileGambar ? \App\Support\Unggah::simpan($fileGambar, 'pembayaran') : null;
        }

        return $data;
    }
}

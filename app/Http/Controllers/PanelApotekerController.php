<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Pembayaran;
use App\Models\Resep;
use App\Services\ResepService;
use Illuminate\Http\Request;

class PanelApotekerController extends Controller
{
    public function __construct(private ResepService $resep) {}

    public function index()
    {
        return view('apoteker.index', [
            'antrean' => Antrean::with(['resep.user', 'resep.items', 'resep.doctor', 'resep.penangan', 'resep.tagihan'])
                ->where('loket', Antrean::LOKET_APOTEK)
                ->whereDate('tanggal', today())
                ->orderBy('nomor')->get(),
            'saya' => auth()->id(),
        ]);
    }

    public function status(Request $request, Resep $resep)
    {
        $data = $request->validate(['status' => ['required', 'string']]);
        // Apoteker yang sedang login dicatat sebagai penangan resep ini (lihat ResepService::ubahStatusApotek).
        $this->resep->ubahStatusApotek($resep, $data['status'], $request->user());

        return back()->with('success', 'Status resep '.$resep->kode.' diperbarui.');
    }

    // Salinan resep yang rapi untuk dicetak atau disimpan sebagai PDF.
    public function cetak(Resep $resep)
    {
        $resep->load(['doctor', 'items', 'antrean', 'user', 'konsultasi.pembayaran', 'tagihan.penerima']);

        return view('resep.cetak', ['resep' => $resep, 'kembali' => route('apoteker.index')]);
    }

    // Halaman harga: apoteker menetapkan harga tiap obat, biaya layanan, dan diskon.
    public function harga(Resep $resep)
    {
        abort_if($resep->status === 'diterbitkan', 404, 'Resep ini belum diteruskan ke apotek.');

        $resep->load(['doctor', 'items', 'user', 'tagihan']);

        return view('apoteker.harga', [
            'resep' => $resep,
            'tagihan' => $resep->tagihan,
            'terkunci' => (bool) $resep->tagihan?->lunas(),
        ]);
    }

    public function simpanHarga(Request $request, Resep $resep)
    {
        abort_if($resep->status === 'diterbitkan', 404, 'Resep ini belum diteruskan ke apotek.');

        $data = $request->validate([
            'harga' => ['required', 'array', 'min:1'],
            'harga.*' => ['required', 'integer', 'min:0', 'max:50000000'],
            'biaya_layanan' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'diskon' => ['nullable', 'integer', 'min:0', 'max:50000000'],
        ], [
            'harga.*.required' => 'Isi harga untuk setiap obat. Isi 0 jika obat tidak dikenakan biaya.',
            'harga.*.integer' => 'Harga harus berupa angka bulat.',
            'harga.*.min' => 'Harga tidak boleh negatif.',
            'harga.*.max' => 'Harga terlalu besar.',
        ]);

        $tagihan = $this->resep->aturHarga(
            $resep,
            $data['harga'],
            (int) ($data['biaya_layanan'] ?? 0),
            (int) ($data['diskon'] ?? 0),
            $request->user()
        );

        return redirect()->route('apoteker.index')->with('success',
            'Harga resep '.$resep->kode.' disimpan. Tagihan obat: '.Pembayaran::rupiah((int) $tagihan->jumlah).'.');
    }
}

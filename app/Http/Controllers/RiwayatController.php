<?php

namespace App\Http\Controllers;

use App\Models\RiwayatCek;
use App\Services\PdfWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $jenis = array_key_exists($request->query('jenis'), RiwayatCek::JENIS) ? $request->query('jenis') : null;

        return view('riwayat.index', [
            'items' => $this->daftar($jenis),
            'jenis' => $jenis,
            'semuaJenis' => RiwayatCek::JENIS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(RiwayatCek::JENIS))],
            'judul' => ['required', 'string', 'max:120'],
            'ringkasan' => ['required', 'string', 'max:1000'],
            'data' => ['nullable', 'array', 'max:20'],
        ]);

        // Hanya nilai sederhana (teks/angka) yang disimpan; panjangnya dibatasi.
        $data['data'] = collect($data['data'] ?? [])
            ->mapWithKeys(fn ($v, $k) => [Str::limit((string) $k, 40, '') => is_scalar($v) ? Str::limit((string) $v, 200) : null])
            ->filter(fn ($v) => $v !== null)
            ->all();

        $riwayat = $request->user()->riwayatCek()->create($data);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $riwayat->id]);
        }

        return redirect()->route('riwayat.index')->with('success', 'Hasil disimpan ke riwayat Anda.');
    }

    public function destroy(RiwayatCek $riwayat)
    {
        $this->pastikanMilikSaya($riwayat);
        $riwayat->delete();

        return redirect()->route('riwayat.index')->with('success', 'Riwayat dihapus.');
    }

    public function pdf(RiwayatCek $riwayat)
    {
        $this->pastikanMilikSaya($riwayat);

        return $this->unduh([$riwayat], 'riwayat-cek-'.$riwayat->id.'.pdf');
    }

    public function pdfSemua(Request $request)
    {
        $jenis = array_key_exists($request->query('jenis'), RiwayatCek::JENIS) ? $request->query('jenis') : null;

        return $this->unduh($this->daftar($jenis)->all(), 'riwayat-cek-sehatku.pdf');
    }

    private function daftar(?string $jenis)
    {
        return request()->user()->riwayatCek()
            ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
            ->latest()
            ->take(100)
            ->get();
    }

    private function pastikanMilikSaya(RiwayatCek $riwayat): void
    {
        abort_unless($riwayat->user_id === request()->user()->id, 404);
    }

    private function unduh(array|\Illuminate\Support\Collection $items, string $nama)
    {
        $pdf = new PdfWriter();
        $zona = 'Asia/Jakarta';

        $pdf->judul('Riwayat Cek Kesehatan');
        $pdf->teks('Nama: '.auth()->user()->name, 11);
        $pdf->teks('Dibuat: '.now($zona)->translatedFormat('d F Y, H:i').' WIB', 10, false, 0, true, 10);
        $pdf->garis();

        if (count($items) === 0) {
            $pdf->teks('Belum ada riwayat yang tersimpan.', 11);
        }

        foreach ($items as $r) {
            $pdf->teks($r->judul, 13, true, 0, false, 2);
            $pdf->teks($r->namaJenis().' · '.$r->created_at->timezone($zona)->translatedFormat('d F Y, H:i').' WIB', 9, false, 0, true, 4);
            $pdf->teks($r->ringkasan, 11, false, 0, false, 4);
            foreach (($r->data ?? []) as $kunci => $nilai) {
                $pdf->teks(RiwayatCek::labelData((string) $kunci).': '.$nilai, 10, false, 14);
            }
            $pdf->garis();
        }

        $pdf->teks('Catatan: hasil dalam dokumen ini bersifat edukatif dan bukan diagnosis. Konsultasikan kondisi Anda dengan tenaga medis.', 9, false, 0, true);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }
}

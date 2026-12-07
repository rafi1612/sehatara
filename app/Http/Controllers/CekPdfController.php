<?php

namespace App\Http\Controllers;

use App\Services\PdfWriter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// Membuat PDF dari riwayat yang disimpan di browser pengunjung.
// Tidak ada data yang disimpan di server.
class CekPdfController extends Controller
{
    public function unduh(Request $request)
    {
        $jenis = config('sehatku.riwayat.jenis');
        $label = config('sehatku.riwayat.label');

        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.jenis' => ['required', Rule::in(array_keys($jenis))],
            'items.*.judul' => ['required', 'string', 'max:120'],
            'items.*.ringkasan' => ['nullable', 'string', 'max:1000'],
            'items.*.waktu' => ['nullable', 'string', 'max:40'],
            'items.*.data' => ['nullable', 'array', 'max:20'],
            'items.*.data.*' => ['nullable', 'string', 'max:200'],
        ]);

        $pdf = new PdfWriter();
        $pdf->judul('Riwayat Cek Kesehatan');
        $pdf->teks('Dibuat dari SehatKu pada '.now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i').' WIB', 10, false, 0, true, 10);
        $pdf->garis();

        foreach ($data['items'] as $item) {
            $pdf->teks(strtoupper($jenis[$item['jenis']]), 9, true, 0, true, 2);
            $pdf->teks($item['judul'], 14, true, 0, false, 3);
            if (! empty($item['waktu']) && ($waktu = $this->waktu($item['waktu'])) !== '') {
                $pdf->teks('Dicatat: '.$waktu, 9.5, false, 0, true, 5);
            }
            if (! empty($item['ringkasan'])) {
                $pdf->teks($item['ringkasan'], 11, false, 0, false, 6);
            }
            foreach ((array) ($item['data'] ?? []) as $kunci => $nilai) {
                $nama = $label[$kunci] ?? Str::ucfirst(str_replace('_', ' ', (string) $kunci));
                $pdf->teks(Str::limit($nama, 60).': '.$nilai, 10, false, 14, false, 2);
            }
            $pdf->spasi(6);
            $pdf->garis();
        }

        $pdf->teks('Hasil ini adalah perkiraan awal dan bukan diagnosis. Untuk kepastian, periksakan diri ke tenaga kesehatan.', 9, false, 0, true);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="riwayat-cek-kesehatan-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf"',
        ]);
    }

    private function waktu(string $iso): string
    {
        try {
            return Carbon::parse($iso)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i').' WIB';
        } catch (\Throwable $e) {
            return '';
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\MetodeBayar;
use App\Models\Pembayaran;
use App\Services\MidtransGateway;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

// Pembayaran pasien, notifikasi Midtrans, dan konfirmasi petugas. Aturan bisnisnya ada di PembayaranService.
class PembayaranController extends Controller
{
    public function __construct(private PembayaranService $layanan, private MidtransGateway $gateway) {}

    // Pasien memilih cara bayar: tunai di loket, atau salah satu rekening/dompet/QRIS yang sedang aktif.
    public function pilih(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);

        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(Pembayaran::JENIS))],
            'pilihan' => ['required', 'string', 'max:40'],
        ], [], ['pilihan' => 'cara bayar']);

        $tagihan = $this->tagihan($konsultasi, $data['jenis']);
        if (! $tagihan) {
            return back()->withErrors(['metode' => 'Belum ada tagihan untuk konsultasi ini.'])->withInput(['jenis' => $data['jenis']]);
        }

        // "tunai", atau ID rekening, dompet, atau QRIS yang sedang aktif.
        $metode = 'tunai';
        $rekening = null;
        if ($data['pilihan'] !== 'tunai') {
            $rekening = MetodeBayar::aktif()->whereKey($data['pilihan'])->first();
            if (! $rekening) {
                return back()->withErrors(['metode' => 'Cara bayar itu sudah tidak tersedia. Pilih cara lain.'])->withInput(['jenis' => $data['jenis']]);
            }
            $metode = 'transfer';
        }

        try {
            $this->layanan->pilihMetode($tagihan, $metode, $rekening, $request->user());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput(['jenis' => $data['jenis']]);
        }

        return back()->with('success', $metode === 'tunai'
            ? 'Anda memilih bayar tunai di loket. Tunjukkan halaman ini ke petugas saat membayar.'
            : 'Tujuan transfer tersimpan: '.$rekening->judulPilihan().'. Transfer tepat sesuai nominal, lalu petugas akan mengonfirmasi.');
    }

    // Pasien memilih bayar online. Pasien diarahkan ke halaman pembayaran Midtrans.
    public function online(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);

        $data = $request->validate(['jenis' => ['required', Rule::in(array_keys(Pembayaran::JENIS))]]);

        $tagihan = $this->tagihan($konsultasi, $data['jenis']);
        if (! $tagihan) {
            return back()->withErrors(['metode' => 'Belum ada tagihan untuk konsultasi ini.']);
        }

        try {
            $url = $this->layanan->mulaiBayarOnline($tagihan, $request->user());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput(['jenis' => $data['jenis']]);
        } catch (RuntimeException $e) {
            return back()->withErrors(['metode' => $e->getMessage()])->withInput(['jenis' => $data['jenis']]);
        }

        return redirect()->away($url);
    }

    // Tombol "Periksa status": memeriksa pembayaran langsung ke Midtrans.
    public function sinkron(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);

        $data = $request->validate(['jenis' => ['required', Rule::in(array_keys(Pembayaran::JENIS))]]);
        $tagihan = $this->tagihan($konsultasi, $data['jenis']);

        if (! $tagihan) {
            return back()->withErrors(['metode' => 'Tagihan tidak ditemukan.']);
        }

        $this->layanan->sinkronGateway($tagihan);
        $tagihan->refresh();

        $pesan = match (true) {
            $tagihan->lunas() => 'Pembayaran sudah diterima. Terima kasih.',
            $tagihan->status === 'menunggu_pembayaran' => 'Pembayaran belum terdeteksi. Selesaikan pembayaran di halaman Midtrans, lalu periksa lagi.',
            default => 'Status tagihan sudah diperbarui.',
        };

        return back()->with('success', $pesan);
    }

    // Notifikasi dari Midtrans. Tidak memakai login atau token CSRF; keamanannya dari tanda tangan SHA512.
    public function notifikasi(Request $request)
    {
        $data = $request->all();

        if (! $this->gateway->tandaTanganValid($data)) {
            Log::warning('Midtrans: notifikasi dengan tanda tangan tidak valid ditolak.', ['order_id' => $data['order_id'] ?? null]);

            return response()->json(['pesan' => 'Tanda tangan tidak valid.'], 403);
        }

        $this->layanan->terapkanNotifikasi($data);

        return response()->json(['ok' => true]);
    }

    // Petugas loket menandai tagihan lunas setelah uang atau transfer diterima.
    public function lunas(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'metode' => ['nullable', Rule::in(array_keys(Pembayaran::METODE_MANUAL))],
        ]);

        $this->layanan->lunaskan($pembayaran, $request->user(), $data['metode'] ?? null);

        return back()->with('success', 'Pembayaran '.$pembayaran->konsultasi->kode.' ('.$pembayaran->jenisLabel().') ditandai lunas.');
    }

    private function milikSaya(Request $request, Konsultasi $k): void
    {
        abort_unless($k->user_id === $request->user()->id, 404);
    }

    private function tagihan(Konsultasi $k, string $jenis): ?Pembayaran
    {
        return Pembayaran::where('konsultasi_id', $k->id)->where('jenis', $jenis)->first();
    }
}

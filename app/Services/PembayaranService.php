<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\MetodeBayar;
use App\Models\Pembayaran;
use App\Models\Resep;
use App\Models\User;
use App\Notifications\PerubahanStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Aturan pembayaran:
// 1. Tarif konsultasi dibuat saat dokter menandai konsultasi selesai. Tarif 0 berarti gratis, tanpa tagihan.
// 2. Tagihan obat dibuat saat apoteker menetapkan harga resep. Apoteker boleh mengubah harga selama belum lunas.
// 3. Pasien membayar online (Midtrans, lunas otomatis) atau memilih tunai/transfer yang dikonfirmasi petugas.
// 4. Resep baru bisa disiapkan dan diberikan setelah tagihan obatnya lunas.
// Tagihan yang sudah lunas tidak bisa diubah lagi.
class PembayaranService
{
    public function __construct(private MidtransGateway $gateway) {}

    // Tarif konsultasi. Dipanggil KonsultasiService saat konsultasi selesai.
    public function buatTagihan(Konsultasi $k): ?Pembayaran
    {
        $k->loadMissing(['doctor', 'user']);
        $tarif = (int) ($k->doctor?->biaya ?? 0);
        if ($tarif <= 0) {
            return null;
        }

        $tagihan = Pembayaran::firstOrCreate(
            ['konsultasi_id' => $k->id, 'jenis' => 'konsultasi'],
            ['jumlah' => $tarif, 'status' => 'belum_bayar']
        );

        if ($tagihan->wasRecentlyCreated) {
            $k->user?->notify(new PerubahanStatus(
                'Tagihan konsultasi',
                'Tagihan konsultasi '.$k->kode.' sebesar '.Pembayaran::rupiah($tarif).'. Bayar secara online atau di loket.',
                route('akun.konsultasi', $k),
                'info'
            ));
        }

        return $tagihan;
    }

    // Tagihan obat mengikuti total resep. Dipanggil ResepService di dalam transaksi yang sudah mengunci resep.
    public function tagihanObat(Resep $resep): Pembayaran
    {
        $total = $resep->totalObat();
        $tagihan = Pembayaran::firstOrNew(['konsultasi_id' => $resep->konsultasi_id, 'jenis' => 'obat']);

        if ($tagihan->exists && $tagihan->lunas()) {
            throw ValidationException::withMessages(['harga' => 'Tagihan obat ini sudah lunas. Harga tidak bisa diubah lagi.']);
        }
        if ($tagihan->exists) {
            $this->lepaskanOnline($tagihan, 'harga');
        }

        $tagihan->forceFill([
            'resep_id' => $resep->id,
            'jumlah' => $total,
            'status' => 'belum_bayar',
            'metode' => null,
            'dipilih_at' => null,
            'lunas_at' => null,
            'dikonfirmasi_oleh' => null,
        ])->save();

        // Total nol berarti resep tidak dikenakan biaya, sehingga langsung dianggap lunas.
        if ($total === 0) {
            $tagihan->forceFill(['status' => 'lunas', 'metode' => 'gratis', 'lunas_at' => now()])->save();
        }

        return $tagihan->refresh();
    }

    // Pasien memilih tunai atau transfer. Petugas loket mengonfirmasi setelah uangnya diterima.
    public function pilihMetode(Pembayaran $tagihan, string $metode, ?MetodeBayar $rekening, User $pasien): void
    {
        DB::transaction(function () use ($tagihan, $metode, $rekening) {
            $terkunci = Pembayaran::whereKey($tagihan->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->lunas()) {
                throw ValidationException::withMessages(['metode' => 'Pembayaran ini sudah lunas.']);
            }

            // Transaksi online yang masih berjalan dibatalkan agar pasien tidak membayar dua kali.
            $this->lepaskanOnline($terkunci, 'metode');

            // Salinan rekening disimpan agar riwayat tetap benar meski rekening diubah atau dihapus admin.
            $terkunci->forceFill([
                'status' => 'menunggu_konfirmasi',
                'metode' => $metode,
                'dipilih_at' => now(),
                'metode_bayar_id' => $rekening?->id,
                'tujuan_nama' => $rekening?->nama,
                'tujuan_nomor' => $rekening?->nomor,
                'tujuan_atas_nama' => $rekening?->atas_nama,
            ])->save();
        });

        $tagihan->refresh()->loadMissing('konsultasi.user');
        $k = $tagihan->konsultasi;
        $rupiah = Pembayaran::rupiah((int) $tagihan->jumlah);
        $pesan = $metode === 'tunai'
            ? "Pasien {$pasien->name} akan membayar tunai di loket untuk {$k->kode} sebesar {$rupiah}."
            : "Pasien {$pasien->name} memilih ".($rekening ? $rekening->judulPilihan() : (Pembayaran::METODE[$metode] ?? $metode))." untuk {$k->kode} sebesar {$rupiah}. Mohon cek dan konfirmasi.";

        foreach (User::where('role', 'petugas')->get() as $petugas) {
            $petugas->notify(new PerubahanStatus('Pembayaran menunggu konfirmasi', $pesan, route('petugas.index'), 'info'));
        }
    }

    // Petugas menandai tagihan lunas setelah menerima uang atau transfer.
    public function lunaskan(Pembayaran $tagihan, User $petugas, ?string $metode = null): void
    {
        $lunas = DB::transaction(function () use ($tagihan, $petugas, $metode) {
            $terkunci = Pembayaran::whereKey($tagihan->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->lunas()) {
                throw ValidationException::withMessages(['status' => 'Pembayaran ini sudah ditandai lunas.']);
            }

            // Bila pasien masih membayar lewat Midtrans, transaksi itu dibatalkan dulu.
            $this->lepaskanOnline($terkunci, 'status');

            $cara = $metode ?: (array_key_exists((string) $terkunci->metode, Pembayaran::METODE_MANUAL) ? $terkunci->metode : 'tunai');
            $terkunci->forceFill([
                'status' => 'lunas',
                'metode' => $cara,
                'lunas_at' => now(),
                'dikonfirmasi_oleh' => $petugas->id,
            ])->save();

            return $terkunci;
        });

        $this->beritahuLunas($lunas);
    }

    // Pasien memilih bayar online. Mengembalikan URL halaman pembayaran Midtrans.
    // Jika transaksi sebelumnya masih berlaku, transaksi itu dipakai lagi agar tidak ada tagihan ganda.
    public function mulaiBayarOnline(Pembayaran $tagihan, User $pasien): string
    {
        if (! $this->gateway->aktif()) {
            throw ValidationException::withMessages(['metode' => 'Pembayaran online belum diaktifkan. Pilih tunai di loket atau transfer bank.']);
        }

        return DB::transaction(function () use ($tagihan, $pasien) {
            $terkunci = Pembayaran::whereKey($tagihan->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->lunas()) {
                throw ValidationException::withMessages(['metode' => 'Tagihan ini sudah lunas.']);
            }
            if (! $terkunci->bisaDibayar()) {
                throw ValidationException::withMessages(['metode' => 'Tagihan ini tidak perlu dibayar.']);
            }

            if ($terkunci->status === 'menunggu_pembayaran'
                && $terkunci->gateway_redirect_url
                && $terkunci->gateway_diperbarui_at?->gt(now()->subHours(23))) {
                return $terkunci->gateway_redirect_url;
            }

            $terkunci->loadMissing(['konsultasi.doctor', 'resep']);
            $k = $terkunci->konsultasi;
            $orderId = 'SHT'.$terkunci->id.'-'.strtoupper(Str::random(8));
            $namaItem = $terkunci->jenis === 'obat'
                ? 'Obat resep '.($terkunci->resep?->kode ?? '')
                : 'Konsultasi '.($k->doctor?->nama ?? $k->kode);

            $hasil = $this->gateway->buatTransaksi([
                'order_id' => $orderId,
                'jumlah' => (int) $terkunci->jumlah,
                'item_id' => $terkunci->jenis,
                'item_nama' => trim($namaItem),
                'nama' => $pasien->name,
                'email' => $pasien->email,
                'telepon' => $pasien->telepon,
                'selesai_url' => route('akun.konsultasi', $k).'?bayar=1',
            ]);

            $terkunci->forceFill([
                'gateway' => 'midtrans',
                'gateway_order_id' => $orderId,
                'gateway_redirect_url' => $hasil['redirect_url'],
                'gateway_status' => 'pending',
                'gateway_jenis' => null,
                'gateway_diperbarui_at' => now(),
                'status' => 'menunggu_pembayaran',
                'metode' => 'online',
                'dipilih_at' => now(),
            ])->save();

            return $hasil['redirect_url'];
        });
    }

    // Memeriksa status langsung ke Midtrans. Dipakai saat pasien kembali dari halaman pembayaran atau
    // menekan "Periksa status", sehingga hasilnya tidak hanya bergantung pada notifikasi.
    public function sinkronGateway(Pembayaran $tagihan): void
    {
        if (! $tagihan->gateway_order_id || ! $this->gateway->aktif()) {
            return;
        }

        $data = $this->gateway->statusOrder((string) $tagihan->gateway_order_id);
        if ($data) {
            $this->terapkanStatus(
                (string) $tagihan->gateway_order_id,
                (string) ($data['transaction_status'] ?? ''),
                (string) ($data['fraud_status'] ?? ''),
                isset($data['payment_type']) ? (string) $data['payment_type'] : null,
                (string) ($data['gross_amount'] ?? '')
            );
        }
    }

    public function sinkronKonsultasi(Konsultasi $k): void
    {
        Pembayaran::where('konsultasi_id', $k->id)
            ->where('status', 'menunggu_pembayaran')
            ->get()
            ->each(fn (Pembayaran $t) => $this->sinkronGateway($t));
    }

    // Notifikasi dari Midtrans. Pemanggil sudah memeriksa tanda tangannya.
    public function terapkanNotifikasi(array $data): void
    {
        $this->terapkanStatus(
            (string) ($data['order_id'] ?? ''),
            (string) ($data['transaction_status'] ?? ''),
            (string) ($data['fraud_status'] ?? ''),
            isset($data['payment_type']) ? (string) $data['payment_type'] : null,
            (string) ($data['gross_amount'] ?? '')
        );
    }

    private function terapkanStatus(string $orderId, string $status, string $fraud, ?string $jenisBayar, string $bruto): void
    {
        if ($orderId === '') {
            return;
        }

        $baru = match ($status) {
            'capture' => match ($fraud) {
                'accept', '' => 'lunas',
                'challenge' => 'menunggu_pembayaran',
                default => 'belum_bayar',
            },
            'settlement' => 'lunas',
            'pending' => 'menunggu_pembayaran',
            'deny', 'cancel', 'expire', 'failure' => 'belum_bayar',
            default => null, // refund dan status lain tidak mengubah tagihan
        };
        if ($baru === null) {
            Log::info('Midtrans: status diabaikan.', ['order_id' => $orderId, 'status' => $status]);

            return;
        }

        $hasil = DB::transaction(function () use ($orderId, $status, $baru, $jenisBayar, $bruto) {
            $terkunci = Pembayaran::where('gateway_order_id', $orderId)->lockForUpdate()->first();
            if (! $terkunci) {
                Log::info('Midtrans: order tidak dikenal atau sudah diganti.', ['order_id' => $orderId]);

                return null;
            }
            if ($terkunci->lunas()) {
                return null;
            }

            if ($baru === 'lunas' && (int) round((float) $bruto) !== (int) $terkunci->jumlah) {
                Log::warning('Midtrans: nominal pembayaran tidak sama dengan tagihan.', [
                    'order_id' => $orderId, 'bruto' => $bruto, 'tagihan' => $terkunci->jumlah,
                ]);

                return null;
            }

            $atribut = [
                'gateway_status' => $status,
                'gateway_jenis' => $jenisBayar ?: $terkunci->gateway_jenis,
                'gateway_diperbarui_at' => now(),
            ];

            if ($baru === 'lunas') {
                $atribut += ['status' => 'lunas', 'metode' => 'online', 'lunas_at' => now(), 'dikonfirmasi_oleh' => null];
            } elseif ($baru === 'belum_bayar') {
                // Transaksi gagal atau kedaluwarsa: tagihan bisa dibayar lagi, dan transaksi berikutnya memakai ID baru.
                $atribut += [
                    'status' => 'belum_bayar',
                    'metode' => null,
                    'gateway' => null,
                    'gateway_order_id' => null,
                    'gateway_redirect_url' => null,
                ];
            } else {
                $atribut['status'] = 'menunggu_pembayaran';
            }

            $terkunci->forceFill($atribut)->save();

            return $terkunci->refresh();
        });

        if ($hasil && $hasil->lunas()) {
            $this->beritahuLunas($hasil);
        }
    }

    // Membatalkan transaksi Midtrans yang masih berjalan sebelum tagihan diubah atau dibayar dengan cara lain.
    // Gagal bila pasien sudah membayar, sehingga tagihan tidak berubah.
    private function lepaskanOnline(Pembayaran $tagihan, string $kunci): void
    {
        if (! $tagihan->gateway_order_id) {
            return;
        }

        if ($this->gateway->aktif() && ! $this->gateway->batalkanOrder((string) $tagihan->gateway_order_id)) {
            throw ValidationException::withMessages([$kunci => 'Pasien sudah membayar lewat pembayaran online. Periksa status pembayaran dulu.']);
        }

        $tagihan->forceFill([
            'gateway' => null,
            'gateway_order_id' => null,
            'gateway_redirect_url' => null,
            'gateway_status' => null,
            'gateway_diperbarui_at' => null,
        ])->save();
    }

    private function beritahuLunas(Pembayaran $tagihan): void
    {
        $tagihan->loadMissing('konsultasi.user', 'resep');
        $k = $tagihan->konsultasi;
        $rupiah = Pembayaran::rupiah((int) $tagihan->jumlah);

        if ($tagihan->jenis === 'obat') {
            $k->user?->notify(new PerubahanStatus(
                'Pembayaran obat diterima',
                "Tagihan obat sebesar {$rupiah} sudah lunas. Apotek akan menyiapkan obat Anda.",
                route('akun.konsultasi', $k),
                'sukses'
            ));

            foreach (User::where('role', 'apoteker')->get() as $apoteker) {
                $apoteker->notify(new PerubahanStatus(
                    'Tagihan obat lunas',
                    'Resep '.($tagihan->resep?->kode ?? '').' sudah dibayar dan siap disiapkan.',
                    route('apoteker.index'),
                    'info'
                ));
            }

            return;
        }

        $k->user?->notify(new PerubahanStatus(
            'Pembayaran konsultasi diterima',
            "Pembayaran konsultasi {$k->kode} sebesar {$rupiah} sudah lunas. Terima kasih.",
            route('akun.konsultasi', $k),
            'sukses'
        ));
    }
}

<?php

namespace App\Services;

use App\Models\Antrean;
use App\Models\Konsultasi;
use App\Models\Medicine;
use App\Models\Pembayaran;
use App\Models\Resep;
use App\Models\User;
use App\Notifications\PerubahanStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResepService
{
    public function __construct(private AntreanService $antrean, private PembayaranService $pembayaran) {}

    // Resep resmi hanya boleh diterbitkan dokter setelah konsultasi berstatus selesai.
    public function terbitkan(Konsultasi $k, array $obat, ?string $catatan, bool $teruskan): Resep
    {
        $resep = DB::transaction(function () use ($k, $obat, $catatan) {
            // Konsultasi dikunci agar dua penerbitan bersamaan (klik ganda) tidak lolos bersamaan.
            $terkunci = Konsultasi::whereKey($k->id)->lockForUpdate()->firstOrFail();

            if ($terkunci->status !== 'selesai') {
                throw ValidationException::withMessages(['resep' => 'Resep resmi hanya dapat diterbitkan setelah konsultasi dan pemeriksaan selesai.']);
            }
            if (Resep::where('konsultasi_id', $terkunci->id)->exists()) {
                throw ValidationException::withMessages(['resep' => 'Resep untuk konsultasi ini sudah pernah diterbitkan.']);
            }

            $resep = Resep::create([
                'kode' => Resep::kodeBaru(),
                'konsultasi_id' => $terkunci->id,
                'user_id' => $terkunci->user_id,
                'doctor_id' => $terkunci->doctor_id,
                'catatan' => $catatan ?: null,
                'status' => 'diterbitkan',
            ]);

            foreach ($obat as $o) {
                $resep->items()->create([
                    'medicine_id' => Medicine::where('nama', $o['nama'])->value('id'),
                    'nama_obat' => $o['nama'],
                    'dosis' => $o['dosis'],
                    'aturan_pakai' => $o['aturan'],
                    'jumlah' => (int) $o['jumlah'],
                ]);
            }

            return $resep;
        });

        $resep->loadMissing('user');
        $resep->user?->notify(new PerubahanStatus(
            'Resep obat diterbitkan',
            "Dokter menerbitkan resep {$resep->kode}. Resep ini dapat dikirim ke apotek.",
            route('akun.resep', $resep),
            'sukses'
        ));

        // Centang "teruskan ke apotek" bawaan aktif. Bila tidak dicentang, pasien dapat meneruskan sendiri.
        if ($teruskan) {
            $this->teruskanApotek($resep);
        }

        return $resep->refresh();
    }

    // Membuat nomor antrean apotek otomatis dan memberi tahu pasien serta apoteker.
    public function teruskanApotek(Resep $resep): Antrean
    {
        $antrean = DB::transaction(function () use ($resep) {
            // Resep dikunci dan diperiksa ulang: klik "Kirim ke apotek" dua kali tidak boleh membuat dua antrean.
            $terkunci = Resep::whereKey($resep->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'diterbitkan') {
                throw ValidationException::withMessages(['resep' => 'Resep ini sudah diteruskan ke apotek.']);
            }

            $antrean = $this->antrean->ambil(Antrean::LOKET_APOTEK, 'A', today(), ['resep_id' => $terkunci->id]);
            $terkunci->update(['status' => 'diteruskan_apotek', 'diteruskan_at' => now()]);

            return $antrean;
        });

        $resep->refresh()->loadMissing('user');
        $resep->user?->notify(new PerubahanStatus(
            'Resep diteruskan ke apotek',
            "Resep {$resep->kode} sudah diteruskan ke apotek. Nomor antrean apotek Anda {$antrean->label}. Apoteker akan menghitung harga obat, lalu Anda membayar sebelum obat diberikan.",
            route('akun.resep', $resep),
            'sukses'
        ));
        foreach (User::where('role', 'apoteker')->get() as $ap) {
            $ap->notify(new PerubahanStatus('Resep baru masuk', "Resep {$resep->kode} menunggu harga dan diproses. Antrean {$antrean->label}.", route('apoteker.index'), 'info'));
        }

        return $antrean;
    }

    // Apoteker menetapkan harga tiap obat, biaya layanan, dan diskon. Tagihan obat dibuat atau diperbarui,
    // lalu pasien diberi tahu. Harga tidak bisa diubah setelah tagihan obat lunas.
    public function aturHarga(Resep $resep, array $harga, int $biayaLayanan, int $diskon, User $apoteker): Pembayaran
    {
        $tagihan = DB::transaction(function () use ($resep, $harga, $biayaLayanan, $diskon, $apoteker) {
            $terkunci = Resep::whereKey($resep->id)->lockForUpdate()->firstOrFail();

            if ($terkunci->status === 'diterbitkan') {
                throw ValidationException::withMessages(['harga' => 'Resep ini belum diteruskan ke apotek.']);
            }
            if ($terkunci->sudahLunas()) {
                throw ValidationException::withMessages(['harga' => 'Tagihan obat resep ini sudah lunas. Harga tidak bisa diubah.']);
            }

            $subtotal = 0;
            foreach ($terkunci->items as $item) {
                if (! array_key_exists($item->id, $harga)) {
                    throw ValidationException::withMessages(['harga' => 'Harga untuk '.$item->nama_obat.' belum diisi.']);
                }
                $subtotal += (int) $harga[$item->id] * (int) $item->jumlah;
            }
            if ($diskon > $subtotal + $biayaLayanan) {
                throw ValidationException::withMessages(['diskon' => 'Diskon tidak boleh lebih besar dari total obat dan biaya layanan.']);
            }

            foreach ($terkunci->items as $item) {
                $item->update(['harga_satuan' => (int) $harga[$item->id]]);
            }

            $terkunci->update([
                'biaya_layanan' => $biayaLayanan,
                'diskon' => $diskon,
                'harga_diatur_at' => now(),
                'harga_diatur_oleh' => $apoteker->id,
            ]);

            return $this->pembayaran->tagihanObat($terkunci);
        });

        $tagihan->loadMissing('resep.user', 'resep.konsultasi');
        $r = $tagihan->resep;
        $rupiah = Pembayaran::rupiah((int) $tagihan->jumlah);

        if ($tagihan->lunas()) {
            $r->user?->notify(new PerubahanStatus('Resep tidak dikenakan biaya', "Resep {$r->kode} tidak dikenakan biaya obat. Obat dapat disiapkan.", route('akun.konsultasi', $r->konsultasi), 'sukses'));
        } else {
            $r->user?->notify(new PerubahanStatus(
                'Tagihan obat siap dibayar',
                "Apoteker sudah menetapkan harga obat untuk resep {$r->kode}. Total {$rupiah}. Bayar dulu sebelum obat diberikan.",
                route('akun.konsultasi', $r->konsultasi),
                'info'
            ));
        }

        return $tagihan;
    }

    // Hanya satu apoteker yang menangani sebuah resep. Apoteker pertama yang memulai menjadi penangannya;
    // apoteker lain tidak bisa mengubah status resep tersebut sampai selesai.
    public function ubahStatusApotek(Resep $resep, string $baru, User $apoteker): void
    {
        DB::transaction(function () use ($resep, $baru, $apoteker) {
            $terkunci = Resep::whereKey($resep->id)->lockForUpdate()->firstOrFail();
            if ((Resep::ALUR_APOTEK[$terkunci->status] ?? null) !== $baru) {
                throw ValidationException::withMessages(['status' => 'Perubahan status tidak sesuai alurnya.']);
            }
            if ($terkunci->apoteker_id !== null && $terkunci->apoteker_id !== $apoteker->id) {
                $penangan = User::find($terkunci->apoteker_id)?->name ?? 'apoteker lain';
                throw ValidationException::withMessages(['status' => 'Resep ini sedang ditangani '.$penangan.'. Hanya apoteker tersebut yang bisa mengubah statusnya.']);
            }
            // Obat baru boleh disiapkan setelah tagihan obatnya lunas.
            if ($baru === 'sedang_disiapkan' && ! $terkunci->sudahLunas()) {
                throw ValidationException::withMessages(['status' => 'Obat belum bisa disiapkan. Pasien harus membayar tagihan obat terlebih dahulu.']);
            }

            $perubahan = ['status' => $baru];
            if ($terkunci->apoteker_id === null) {
                $perubahan['apoteker_id'] = $apoteker->id;
                $perubahan['ditangani_at'] = now();
            }
            $terkunci->update($perubahan);

            $antrean = $terkunci->antrean;
            if ($antrean) {
                $antrean->update(['status' => match ($baru) {
                    'siap_diambil' => 'dipanggil',
                    'diambil' => 'selesai',
                    default => 'menunggu',
                }]);
            }
        });

        $resep->refresh()->loadMissing(['user', 'antrean']);
        $pesan = match ($baru) {
            'sedang_disiapkan' => 'Resep Anda sedang disiapkan oleh apoteker.',
            'siap_diambil' => 'Obat sudah siap. Silakan ke loket apotek dengan nomor antrean '.($resep->antrean?->label ?? '-').'.',
            default => 'Obat sudah diserahkan. Semoga lekas sembuh.',
        };
        $resep->user?->notify(new PerubahanStatus('Status resep diperbarui', $pesan, route('akun.resep', $resep), 'info'));
    }
}

<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

// Pembayaran online lewat API Midtrans (Snap). Midtrans menampilkan pilihan metode bayar kepada pasien:
// virtual account bank, QRIS, e-wallet, kartu kredit/debit, dan gerai ritel. Kunci diatur di .env.
class MidtransGateway
{
    public function aktif(): bool
    {
        return IntegrasiService::midtransSiap();
    }

    public function produksi(): bool
    {
        return IntegrasiService::midtransProduksi();
    }

    // Membuat transaksi Snap dan mengembalikan URL halaman pembayaran Midtrans.
    // $p berisi: order_id, jumlah, item_id, item_nama, nama, email, telepon, selesai_url.
    public function buatTransaksi(array $p): array
    {
        $body = [
            'transaction_details' => [
                'order_id' => $p['order_id'],
                'gross_amount' => (int) $p['jumlah'],
            ],
            'item_details' => [[
                'id' => $p['item_id'],
                'price' => (int) $p['jumlah'],
                'quantity' => 1,
                'name' => Str::limit((string) $p['item_nama'], 50, ''),
            ]],
            'customer_details' => array_filter([
                'first_name' => Str::limit((string) $p['nama'], 20, ''),
                'email' => $p['email'] ?? null,
                'phone' => $p['telepon'] ?? null,
            ]),
            'expiry' => ['unit' => 'hour', 'duration' => 24],
            'callbacks' => ['finish' => $p['selesai_url']],
        ];

        $metode = IntegrasiService::midtransMetode();
        if ($metode !== []) {
            $body['enabled_payments'] = $metode;
        }

        $respon = $this->http()->post($this->urlSnap().'/snap/v1/transactions', $body);

        if (! $respon->successful() || ! $respon->json('redirect_url')) {
            Log::error('Midtrans: gagal membuat transaksi.', ['status' => $respon->status(), 'isi' => $respon->body()]);

            throw new RuntimeException('Pembayaran online belum bisa dimulai. Coba lagi sebentar lagi, atau pilih tunai di loket.');
        }

        return [
            'token' => (string) $respon->json('token'),
            'redirect_url' => (string) $respon->json('redirect_url'),
        ];
    }

    // Status transaksi langsung dari Midtrans. Mengembalikan null jika order tidak ditemukan atau gagal diperiksa.
    public function statusOrder(string $orderId): ?array
    {
        $respon = $this->http()->get($this->urlApi().'/v2/'.rawurlencode($orderId).'/status');

        if ($respon->status() === 404) {
            return null;
        }
        if (! $respon->successful()) {
            Log::warning('Midtrans: gagal memeriksa status.', ['order' => $orderId, 'status' => $respon->status()]);

            return null;
        }

        return $respon->json();
    }

    // Membatalkan transaksi yang belum dibayar. Jika Midtrans menolak, cek apakah transaksinya memang sudah
    // batal atau kedaluwarsa. Mengembalikan false bila transaksi masih bisa dibayar atau sudah dibayar.
    public function batalkanOrder(string $orderId): bool
    {
        $respon = $this->http()->post($this->urlApi().'/v2/'.rawurlencode($orderId).'/cancel');
        if ($respon->successful()) {
            return true;
        }

        $status = $this->statusOrder($orderId);

        return in_array($status['transaction_status'] ?? null, ['cancel', 'expire', 'deny', 'failure'], true);
    }

    // Tanda tangan notifikasi Midtrans: SHA512(order_id + status_code + gross_amount + server_key).
    public function tandaTanganValid(array $data): bool
    {
        if (! $this->aktif() || ! isset($data['order_id'], $data['status_code'], $data['gross_amount'], $data['signature_key'])) {
            return false;
        }

        $seharusnya = hash(
            'sha512',
            $data['order_id'].$data['status_code'].$data['gross_amount'].IntegrasiService::midtransServerKey()
        );

        return hash_equals($seharusnya, (string) $data['signature_key']);
    }

    private function http(): PendingRequest
    {
        return Http::withBasicAuth(IntegrasiService::midtransServerKey(), '')
            ->acceptJson()
            ->timeout(20);
    }

    private function urlSnap(): string
    {
        return $this->produksi() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
    }

    private function urlApi(): string
    {
        return $this->produksi() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }
}

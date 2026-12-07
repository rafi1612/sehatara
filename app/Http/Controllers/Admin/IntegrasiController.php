<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\IntegrasiService;
use Illuminate\Http\Request;

// Kredensial Login Google dan Pembayaran Online (Midtrans). Rahasia disimpan terenkripsi di database.
class IntegrasiController extends Controller
{
    public function edit()
    {
        return view('admin.integrasi.edit', [
            'googleClientId' => IntegrasiService::googleClientId(),
            'googleSecretTersimpan' => IntegrasiService::googleClientSecret() !== '',
            'googleSiap' => IntegrasiService::googleSiap(),
            'redirectGoogle' => config('services.google.redirect') ?: route('masuk.google.kembali'),
            'midtransClientKey' => IntegrasiService::midtransClientKey(),
            'midtransSecretTersimpan' => IntegrasiService::midtransServerKey() !== '',
            'midtransSiap' => IntegrasiService::midtransSiap(),
            'midtransProduksi' => IntegrasiService::midtransProduksi(),
            'midtransMetode' => implode(',', IntegrasiService::midtransMetode()),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'google_client_id' => ['nullable', 'string', 'max:255'],
            'google_client_secret' => ['nullable', 'string', 'max:255'],
            'midtrans_client_key' => ['nullable', 'string', 'max:120'],
            'midtrans_server_key' => ['nullable', 'string', 'max:120'],
            'midtrans_metode' => ['nullable', 'string', 'max:255'],
        ]);

        IntegrasiService::simpan('integrasi_google_client_id', trim((string) ($data['google_client_id'] ?? '')));
        IntegrasiService::simpanRahasia('integrasi_google_client_secret', trim((string) ($data['google_client_secret'] ?? '')) ?: null);
        IntegrasiService::simpan('integrasi_midtrans_client_key', trim((string) ($data['midtrans_client_key'] ?? '')));
        IntegrasiService::simpanRahasia('integrasi_midtrans_server_key', trim((string) ($data['midtrans_server_key'] ?? '')) ?: null);
        IntegrasiService::simpan('integrasi_midtrans_produksi', $request->boolean('midtrans_produksi') ? '1' : '0');
        IntegrasiService::simpan('integrasi_midtrans_metode', trim((string) ($data['midtrans_metode'] ?? '')));

        return back()->with('success', 'Pengaturan integrasi disimpan. Rahasia (client secret dan server key) dienkripsi di database.');
    }
}

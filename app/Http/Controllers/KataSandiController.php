<?php

namespace App\Http\Controllers;

use App\Notifications\PerubahanStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Ubah kata sandi untuk pasien (di Akun Saya) dan staf (dokter, apoteker).
class KataSandiController extends Controller
{
    public function edit(Request $request)
    {
        $staf = $request->user()->isStaf();

        return view($staf ? 'staf.password' : 'akun.password', [
            'aksi' => route($staf ? 'staf.password.simpan' : 'akun.password.simpan'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $staf = $user->isStaf();

        $data = $request->validate([
            'password_lama' => ['required', 'string', 'current_password'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed', 'different:password_lama'],
        ]);

        // Atribut password memakai cast "hashed", jadi nilai ini otomatis di-hash.
        $user->update(['password' => $data['password_baru']]);

        // Sesi di perangkat lain dikeluarkan; sesi ini tetap masuk.
        Auth::logoutOtherDevices($data['password_baru']);
        $request->session()->regenerate();

        $user->notify(new PerubahanStatus(
            'Kata sandi diubah',
            'Kata sandi akun Anda baru saja diubah. Jika ini bukan Anda, segera hubungi admin SehatKu.',
            $user->beranda(),
            'peringatan'
        ));

        return redirect()->route($staf ? 'staf.password' : 'akun.password')->with('success', 'Kata sandi berhasil diubah.');
    }
}

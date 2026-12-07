<?php

namespace App\Http\Controllers;

use App\Services\AkunService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Pengaturan akun pasien: nonaktifkan atau hapus akun sendiri.
class AkunPengaturanController extends Controller
{
    public function nonaktifkan(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->isPasien(), 403);

        app(AkunService::class)->nonaktifkan($user);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')
            ->with('success', 'Akun Anda sudah dinonaktifkan. Masuk kembali kapan saja untuk mengaktifkannya.');
    }

    public function hapus(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->isPasien(), 403);

        $data = $request->validate([
            'konfirmasi_email' => ['required', 'string', 'max:150'],
            'setuju' => ['accepted'],
        ], [
            'setuju.accepted' => 'Centang persetujuan untuk melanjutkan.',
        ]);

        app(AkunService::class)->hapus($user, $data['konfirmasi_email']);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('success', 'Akun Anda sudah dihapus. Terima kasih sudah menggunakan SehatKu.');
    }
}

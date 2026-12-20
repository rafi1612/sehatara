<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

// Lupa dan atur ulang kata sandi untuk akun pasien. Tautan dikirim lewat email (lihat AppServiceProvider).
// Balasan formulir lupa kata sandi selalu sama, terdaftar atau tidak, agar tidak bisa dipakai untuk mengecek email.
class PasswordResetController extends Controller
{
    public function lupa()
    {
        return view('auth.lupa-sandi');
    }

    public function kirimTautan(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:150']], [
            'email.required' => 'Isi email akun Anda.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Hanya akun pasien yang bisa memakai lupa kata sandi. Akun staf dan admin diatur oleh pengelola.
        $user = User::where('email', $data['email'])->first();
        if ($user && $user->isPasien()) {
            try {
                // Token dibuat langsung agar tautannya bisa ditampilkan di layar saat pengembangan lokal.
                $token = Password::broker()->createToken($user);
                $user->sendPasswordResetNotification($token);

                if (app()->environment('local')) {
                    session()->flash('tautan_lokal', route('sandi.atur', ['token' => $token, 'email' => $user->email]));
                }
            } catch (Throwable $e) {
                Log::error('Lupa kata sandi: email tidak terkirim.', ['pesan' => $e->getMessage()]);
            }
        }

        return back()->with('success', 'Jika email terdaftar, tautan untuk mengatur kata sandi baru sudah kami kirim. Periksa juga folder spam.');
    }

    public function atur(Request $request, string $token)
    {
        return view('auth.reset-sandi', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Isi kata sandi baru.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! $user->isPasien()) {
            return $this->gagal($data['email']);
        }

        $status = Password::broker()->reset(
            [
                'email' => $user->email,
                'token' => $data['token'],
                'password' => $data['password'],
                'password_confirmation' => $data['password'],
            ],
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->gagal($data['email']);
        }

        // Sesi di perangkat lain otomatis keluar (AuthenticateSession memeriksa hash kata sandi).
        return redirect()->route('masuk')->with('success', 'Kata sandi Anda sudah diperbarui. Silakan masuk dengan kata sandi baru.');
    }

    private function gagal(string $email)
    {
        return back()->withInput(['email' => $email])
            ->withErrors(['email' => 'Tautan atur ulang tidak valid atau sudah kedaluwarsa. Minta tautan baru.']);
    }
}

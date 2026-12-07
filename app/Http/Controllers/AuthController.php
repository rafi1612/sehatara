<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** Login admin (tetap terpisah). */
    public function showAdminLogin()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login', ['admin' => true]);
    }

    /** Masuk khusus admin. Akun non-admin ditolak. */
    public function loginAdmin(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return redirect()->route('admin.masuk')->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.masuk')->withErrors(['email' => 'Akun ini tidak memiliki akses admin.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /** Keluar dari Panel Admin. Hanya mengakhiri sesi di host admin, tidak menyentuh sesi pasien atau staf. */
    public function logoutAdmin(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.masuk')->with('success', 'Anda sudah keluar dari panel admin.');
    }

    /** Halaman masuk khusus pasien. Akun staf dan admin ditolak. */
    public function showMasuk()
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->beranda());
        }

        return view('auth.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        // Halaman ini khusus pasien. Akun lain ditolak dengan pesan yang sama seperti salah kata sandi.
        if (! Auth::user()->isPasien()) {
            return $this->tolakDanKeluar($request, 'masuk', 'Email atau kata sandi salah.', $data['email']);
        }

        // Akun yang dinonaktifkan pemiliknya aktif kembali saat masuk.
        $diaktifkan = Auth::user()->nonaktif_at !== null;
        if ($diaktifkan) {
            app(\App\Services\AkunService::class)->aktifkanUlang(Auth::user());
        }

        $request->session()->regenerate();

        // Kembali ke halaman yang tadi dituju (mis. pindai QR check-in) bila ada; jika tidak, ke beranda.
        return redirect()->intended(Auth::user()->beranda())
            ->with('success', $diaktifkan ? 'Akun Anda sudah diaktifkan kembali. Selamat datang.' : null);
    }

    /** Portal Staf untuk dokter dan apoteker. */
    public function showStafMasuk()
    {
        if (Auth::check() && Auth::user()->isStaf()) {
            return redirect()->to(Auth::user()->beranda());
        }

        return view('auth.staf-masuk');
    }

    public function stafMasuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        // Portal ini khusus dokter dan apoteker. Akun lain ditolak dengan pesan yang sama seperti salah kata sandi.
        if (! Auth::user()->isStaf()) {
            return $this->tolakDanKeluar($request, 'staf.masuk', 'Email atau kata sandi salah.', $data['email']);
        }

        $request->session()->regenerate();

        return redirect()->to(Auth::user()->beranda());
    }

    public function stafKeluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staf.masuk')->with('success', 'Anda sudah keluar dari Portal Staf.');
    }

    private function tolakDanKeluar(Request $request, string $ke, string $pesan, string $email)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($ke)->withErrors(['email' => $pesan])->onlyInput('email');
    }

    public function showDaftar()
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->beranda());
        }

        return view('auth.daftar');
    }

    // Pendaftaran selalu membuat akun pasien. Peran tidak bisa dipilih dari formulir.
    public function daftar(Request $request)
    {
        $request->merge(['telepon' => User::normalisasiTelepon($request->input('telepon'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'max:20', 'regex:/^0[0-9]{8,13}$/'],
            'tanggal_lahir' => ['required', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kota' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'setuju' => ['accepted'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Contoh: 081234567890.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date_format' => 'Tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin.',
            'setuju.accepted' => 'Anda perlu menyetujui penggunaan data untuk melanjutkan.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'telepon' => $data['telepon'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'kota' => $data['kota'] ?? null,
            'password' => $data['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended($user->beranda())->with('success', 'Akun Anda sudah dibuat. Selamat datang di SehatKu.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(\App\Support\Tautan::beranda())->with('success', 'Anda sudah keluar.');
    }
}

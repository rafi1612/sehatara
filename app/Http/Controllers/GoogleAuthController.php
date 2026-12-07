<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AkunService;
use App\Services\IntegrasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// Masuk, daftar, dan hubungkan akun pasien dengan Google (OAuth 2.0, langsung ke Google API).
// Hanya akun pasien yang boleh memakai Google. Akun staf dan admin tidak pernah ditautkan ke Google.
class GoogleAuthController extends Controller
{
    private const URL_IZIN = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const URL_TOKEN = 'https://oauth2.googleapis.com/token';
    private const URL_PROFIL = 'https://openidconnect.googleapis.com/v1/userinfo';

    // Pasien menekan "Masuk dengan Google" atau "Daftar dengan Google".
    public function arahkan(Request $request)
    {
        return $this->kirimKeGoogle($request, 'masuk');
    }

    // Pasien yang sudah masuk menekan "Hubungkan akun Google" di Profil Saya.
    public function hubungkan(Request $request)
    {
        abort_unless($request->user()?->isPasien(), 403);

        return $this->kirimKeGoogle($request, 'hubungkan');
    }

    // Melepas akun Google. Pasien tetap bisa masuk dengan email dan kata sandi.
    public function putus(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->isPasien(), 403);

        $user->forceFill(['google_id' => null])->save();

        return redirect()->route('akun.index')->with('success',
            'Akun Google dilepas. Anda tetap bisa masuk dengan email dan kata sandi. Belum punya kata sandi? Gunakan "Lupa kata sandi" di halaman masuk.');
    }

    // Google mengarahkan kembali ke sini dengan kode, atau dengan error bila izin dibatalkan.
    public function kembali(Request $request)
    {
        $oauth = $request->session()->pull('google_oauth');
        $mode = is_array($oauth) ? ($oauth['mode'] ?? 'masuk') : 'masuk';
        $halamanGagal = $mode === 'hubungkan' ? route('akun.index') : route('masuk');

        if (! is_array($oauth) || ! hash_equals((string) ($oauth['state'] ?? ''), (string) $request->query('state', ''))) {
            return redirect($halamanGagal)->withErrors(['google' => 'Permintaan masuk Google tidak valid atau sudah kedaluwarsa. Coba lagi.']);
        }
        if ($request->filled('error')) {
            return redirect($halamanGagal)->withErrors(['google' => 'Masuk dengan Google dibatalkan.']);
        }
        if (! $this->aktif() || ! $request->filled('code')) {
            return redirect($halamanGagal)->withErrors(['google' => 'Masuk dengan Google tidak dapat dilanjutkan. Coba lagi.']);
        }

        $profil = $this->ambilProfil((string) $request->query('code'));
        if (! $profil || empty($profil['sub']) || empty($profil['email'])) {
            return redirect($halamanGagal)->withErrors(['google' => 'Google tidak dapat memverifikasi akun Anda. Coba lagi.']);
        }
        if (! filter_var($profil['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return redirect($halamanGagal)->withErrors(['google' => 'Email Google Anda belum diverifikasi. Verifikasi dulu di akun Google Anda.']);
        }

        return $mode === 'hubungkan'
            ? $this->hubungkanAkun($request, $profil)
            : $this->masukAtauDaftar($request, $profil);
    }

    private function kirimKeGoogle(Request $request, string $mode)
    {
        $halamanGagal = $mode === 'hubungkan' ? route('akun.index') : route('masuk');

        if (! $this->aktif()) {
            return redirect($halamanGagal)->withErrors(['google' => 'Masuk dengan Google belum aktif. Admin perlu mengisi Client ID dan Client Secret di menu Integrasi.']);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth', ['state' => $state, 'mode' => $mode]);

        return redirect()->away(self::URL_IZIN.'?'.http_build_query([
            'client_id' => IntegrasiService::googleClientId(),
            'redirect_uri' => $this->urlKembali(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    // Menukar kode dengan token akses, lalu mengambil profil dasar (sub, email, nama) dari Google.
    private function ambilProfil(string $kode): ?array
    {
        $token = Http::asForm()->acceptJson()->timeout(15)->post(self::URL_TOKEN, [
            'code' => $kode,
            'client_id' => IntegrasiService::googleClientId(),
            'client_secret' => IntegrasiService::googleClientSecret(),
            'redirect_uri' => $this->urlKembali(),
            'grant_type' => 'authorization_code',
        ]);

        if (! $token->successful() || ! $token->json('access_token')) {
            Log::warning('Google: gagal menukar kode otorisasi.', ['status' => $token->status()]);

            return null;
        }

        $profil = Http::withToken((string) $token->json('access_token'))
            ->acceptJson()
            ->timeout(15)
            ->get(self::URL_PROFIL);

        return $profil->successful() ? $profil->json() : null;
    }

    private function masukAtauDaftar(Request $request, array $profil)
    {
        $sub = (string) $profil['sub'];
        $email = Str::lower((string) $profil['email']);

        $user = User::where('google_id', $sub)->first()
            ?? User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && ! $user->isPasien()) {
            return redirect()->route('masuk')->withErrors(['google' => 'Akun ini tidak bisa masuk dengan Google. Gunakan email dan kata sandi.']);
        }

        $baru = false;
        if (! $user) {
            $user = User::create([
                'name' => Str::limit(trim((string) ($profil['name'] ?? '')) ?: Str::before($email, '@'), 100, ''),
                'email' => $email,
                'password' => Str::random(64), // acak; pasien bisa membuat kata sandi lewat "Lupa kata sandi"
                'role' => 'user',
                'google_id' => $sub,
            ]);
            $baru = true;
        } elseif ($user->google_id && $user->google_id !== $sub) {
            return redirect()->route('masuk')->withErrors(['google' => 'Akun SehatKu ini sudah terhubung dengan akun Google lain.']);
        } elseif (! $user->google_id) {
            // Akun pasien yang sudah ada dan emailnya diverifikasi Google ditautkan otomatis.
            $user->forceFill(['google_id' => $sub])->save();
        }

        // Akun dibuat langsung saat tombol Google ditekan. Data diri bisa dilengkapi kapan saja di Profil Saya.
        $akun = app(AkunService::class);
        if ($baru) {
            $akun->catat($user, 'daftar_google', 'Akun dibuat lewat Masuk dengan Google.');
        }
        $akun->aktifkanUlang($user);

        Auth::login($user);
        $request->session()->regenerate();

        $pesan = $baru
            ? 'Akun SehatKu Anda sudah dibuat. Lengkapi data diri di Profil Saya kapan saja.'
            : 'Selamat datang kembali, '.$user->name.'.';

        return redirect()->intended($user->beranda())->with('success', $pesan);
    }

    private function hubungkanAkun(Request $request, array $profil)
    {
        $user = $request->user();
        if (! $user || ! $user->isPasien()) {
            return redirect()->route('masuk')->withErrors(['google' => 'Silakan masuk sebagai pasien untuk menghubungkan akun Google.']);
        }

        $sub = (string) $profil['sub'];
        if (User::where('google_id', $sub)->where('id', '!=', $user->id)->exists()) {
            return redirect()->route('akun.index')->withErrors(['google' => 'Akun Google ini sudah terhubung ke akun SehatKu lain.']);
        }

        $user->forceFill(['google_id' => $sub])->save();

        return redirect()->route('akun.index')->with('success', 'Akun Google berhasil dihubungkan. Anda bisa masuk dengan tombol Masuk dengan Google.');
    }

    private function aktif(): bool
    {
        return IntegrasiService::googleSiap();
    }

    private function urlKembali(): string
    {
        return config('services.google.redirect') ?: route('masuk.google.kembali');
    }
}

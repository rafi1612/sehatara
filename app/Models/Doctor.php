<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Doctor extends Model
{
    use HasUlids;

    protected $fillable = ['nama', 'spesialis', 'bidang', 'ikon', 'jadwal', 'durasi_menit', 'biaya', 'aktif', 'menerima_janji', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    protected $casts = ['aktif' => 'boolean', 'menerima_janji' => 'boolean'];

    // Ikon cadangan saat foto belum diunggah. Berupa ikon garis SVG, bukan emoji.
    public const IKON = [
        'stethoscope' => 'Stetoskop (dokter)',
        'user' => 'Orang (umum)',
        'activity' => 'Denyut (perawat)',
        'pill' => 'Pil (apoteker)',
        'heart' => 'Hati (psikolog)',
        'smile' => 'Senyum (konselor)',
    ];

    // Daftar bawaan. Sumber utama kini tabel jenis_dokter dan bidang_dokter (diatur admin di Jenis Dokter);
    // konstanta ini hanya cadangan bila slug tidak ditemukan di database, dan dasar pemetaan teks spesialis.
    public const KATEGORI = [
        'umum' => [
            'nama' => 'Dokter Umum',
            'deskripsi' => 'Untuk keluhan umum dan penyakit biasa, seperti demam, flu, batuk, diare, sakit kepala, nyeri ringan, dan konsultasi kesehatan rutin.',
        ],
        'spesialis' => [
            'nama' => 'Dokter Spesialis',
            'deskripsi' => 'Untuk penyakit yang membutuhkan keahlian khusus, seperti kanker, penyakit jantung, stroke, paru, kehamilan, dan lainnya. Pilih bidang sesuai keluhan Anda.',
        ],
    ];

    // Bidang: 'umum' untuk Dokter Umum, sisanya bidang spesialis yang spesifik.
    public const BIDANG = [
        'umum' => ['nama' => 'Dokter Umum', 'contoh' => 'Demam, flu, batuk, diare, nyeri ringan'],
        'onkologi' => ['nama' => 'Kanker (Onkologi)', 'contoh' => 'Benjolan mencurigakan, kanker, kemoterapi'],
        'kardiologi' => ['nama' => 'Jantung (Kardiologi)', 'contoh' => 'Nyeri dada, jantung berdebar, tekanan darah tinggi'],
        'saraf' => ['nama' => 'Saraf & Otak (Neurologi)', 'contoh' => 'Stroke, kejang, kesemutan, sakit kepala berat'],
        'paru' => ['nama' => 'Paru & Pernapasan (Pulmonologi)', 'contoh' => 'Asma, TBC, sesak napas berkepanjangan'],
        'penyakit-dalam' => ['nama' => 'Penyakit Dalam (Internis)', 'contoh' => 'Diabetes, ginjal, liver, maag kronis'],
        'anak' => ['nama' => 'Anak (Spesialis Anak)', 'contoh' => 'Tumbuh kembang, imunisasi, penyakit pada anak'],
        'kandungan' => ['nama' => 'Kandungan (Obgyn)', 'contoh' => 'Kehamilan, kesehatan ibu, gangguan haid'],
        'kulit' => ['nama' => 'Kulit & Kelamin (Dermatologi)', 'contoh' => 'Jerawat, ruam, gatal, penyakit kulit'],
        'mata' => ['nama' => 'Mata (Oftalmologi)', 'contoh' => 'Mata merah, penglihatan kabur'],
        'tulang' => ['nama' => 'Tulang & Sendi (Ortopedi)', 'contoh' => 'Patah tulang, nyeri sendi, cedera olahraga'],
        'gigi' => ['nama' => 'Gigi & Mulut', 'contoh' => 'Sakit gigi, gusi berdarah'],
        'jiwa' => ['nama' => 'Kesehatan Jiwa (Psikiatri)', 'contoh' => 'Cemas, depresi, gangguan tidur, stres'],
    ];

    protected static function booted(): void
    {
        // Dokter baru tanpa bidang eksplisit diisi dari teks spesialisnya. Profil apoteker tidak bisa dibooking.
        static::creating(function (Doctor $d) {
            if (! array_key_exists('bidang', $d->getAttributes())) {
                $d->bidang = self::bidangDariSpesialis((string) $d->spesialis);
            }
            if (! array_key_exists('aktif', $d->getAttributes()) && stripos((string) $d->spesialis, 'apoteker') !== false) {
                $d->aktif = false;
            }
        });
    }

    public static function bidangDariSpesialis(string $teks): string
    {
        $s = mb_strtolower($teks);
        $peta = [
            'onkologi' => 'onkologi', 'kanker' => 'onkologi',
            'kardiologi' => 'kardiologi', 'jantung' => 'kardiologi',
            'saraf' => 'saraf', 'neurolog' => 'saraf',
            'paru' => 'paru', 'pulmonolog' => 'paru',
            'penyakit dalam' => 'penyakit-dalam', 'internis' => 'penyakit-dalam',
            'anak' => 'anak',
            'kandungan' => 'kandungan', 'obstetri' => 'kandungan', 'obgyn' => 'kandungan',
            'kulit' => 'kulit', 'dermatolog' => 'kulit', 'kelamin' => 'kulit',
            'mata' => 'mata', 'oftalmolog' => 'mata',
            'tulang' => 'tulang', 'ortopedi' => 'tulang',
            'gigi' => 'gigi',
            'psikolog' => 'jiwa', 'psikiater' => 'jiwa', 'jiwa' => 'jiwa',
        ];
        foreach ($peta as $kata => $bidang) {
            if (str_contains($s, $kata)) {
                return $bidang;
            }
        }

        return 'umum';
    }

    // Tarif konsultasi dalam rupiah. 0 berarti gratis.
    public function biayaLabel(): string
    {
        return (int) $this->biaya > 0 ? Pembayaran::rupiah((int) $this->biaya) : 'Gratis';
    }

    public function ikonAman(): string
    {
        return array_key_exists((string) $this->ikon, self::IKON) ? $this->ikon : 'stethoscope';
    }

    public function namaBidang(): string
    {
        return BidangDokter::namaDari((string) ($this->bidang ?: 'umum'));
    }

    // Slug jenis dokter tempat bidang ini berada (mis. umum atau spesialis).
    public function kategori(): string
    {
        $jenis = BidangDokter::with('jenis')->where('slug', $this->bidang ?: 'umum')->first()?->jenis;

        return $jenis?->slug ?? (($this->bidang ?: 'umum') === 'umum' ? 'umum' : 'spesialis');
    }

    public function jadwalPraktik(): HasMany
    {
        return $this->hasMany(JadwalDokter::class);
    }

    public function jadwalKhusus(): HasMany
    {
        return $this->hasMany(JadwalKhusus::class);
    }

    public function libur(): HasMany
    {
        return $this->hasMany(JadwalLibur::class);
    }

    public function konsultasi(): HasMany
    {
        return $this->hasMany(Konsultasi::class);
    }

    public function akun(): HasOne
    {
        return $this->hasOne(User::class, 'doctor_id');
    }

    // Profil apoteker tampil di Tim Medis, tetapi tidak bisa dipesan. Akun apoteker dibuat di menu Pengguna.
    public function profilApoteker(): bool
    {
        return stripos((string) $this->spesialis, 'apoteker') !== false;
    }

    // Durasi per pasien dari jadwal yang aktif. Bisa berbeda antarjadwal, misalnya "20–30 menit".
    public function ringkasanDurasi(): string
    {
        $daftar = $this->jadwalPraktik()->where('aktif', true)->pluck('durasi_menit')->filter()->unique()->sort()->values();
        if ($daftar->isEmpty()) {
            return (int) $this->durasi_menit.' menit';
        }

        return $daftar->count() === 1 ? $daftar->first().' menit' : $daftar->first().'–'.$daftar->last().' menit';
    }

    // Ringkasan jadwal untuk kartu dokter. Diambil dari jadwal praktik; teks lama dipakai bila belum ada aturan.
    public function ringkasanJadwal(): string
    {
        $aturan = $this->jadwalPraktik()->where('aktif', true)->orderBy('hari')->orderBy('jam_mulai')->get();
        if ($aturan->isEmpty()) {
            return $this->jadwal ?: 'Jadwal belum diatur';
        }

        return $aturan->map(fn ($r) => $r->namaHari().' '.$r->jamMulai().'–'.$r->jamSelesai())->implode(', ');
    }

    // Jadwal praktik satu baris per hari, untuk ditampilkan rapi di halaman pemesanan dan daftar dokter.
    // Mengembalikan kosong bila belum ada jadwal aktif (tampilan memakai teks cadangan).
    public function jadwalPerHari(): array
    {
        return $this->jadwalPraktik()->where('aktif', true)->orderBy('hari')->orderBy('jam_mulai')->get()
            ->map(fn ($r) => ['hari' => $r->namaHari(), 'jam' => $r->rentang(), 'durasi' => (int) $r->durasi_menit])
            ->values()->all();
    }
}

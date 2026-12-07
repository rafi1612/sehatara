<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\JenisDokter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Tim medis: admin menambah, mengubah nama dan bidang spesialis dokter, dan membuat akun login dokter
// (dokter umum maupun spesialis). Dokter yang aktif langsung tampil di halaman Konsultasi Dokter.
class DoctorController extends Controller
{
    use HandlesImages;

    // Kolom yang boleh masuk ke tabel doctors. Sisanya (akun, bidang baru, hapus_gambar) diproses terpisah.
    private const KOLOM_DOKTER = ['nama', 'spesialis', 'bidang', 'ikon', 'jadwal', 'durasi_menit', 'biaya', 'aktif', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    public function index()
    {
        return view('admin.doctors.index', [
            'items' => Doctor::with('akun')->orderBy('nama')->get(),
            'bidangMap' => BidangDokter::with('jenis')->get()->keyBy('slug'),
        ]);
    }

    public function create()
    {
        return view('admin.doctors.form', ['item' => new Doctor(), 'akun' => null, 'jenisList' => $this->jenisList()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $akun = $this->validasiAkun($request, null);
        $data['gambar'] = $this->simpanGambar($request, 'doctors');

        $doctor = DB::transaction(function () use ($data, $akun) {
            $data['bidang'] = $this->tentukanBidang($data);
            $doctor = Doctor::create(Arr::only($data, self::KOLOM_DOKTER));

            // Dokter baru langsung punya jadwal mingguan awal supaya bisa dipesan. Dokter bisa mengubahnya di panelnya.
            foreach ([1, 2, 3, 4, 5] as $hari) {
                $doctor->jadwalPraktik()->create([
                    'hari' => $hari, 'jam_mulai' => '09:00', 'jam_selesai' => '12:00',
                    'durasi_menit' => $doctor->durasi_menit ?: 30, 'aktif' => true,
                ]);
            }

            if ($akun['email']) {
                User::create(['name' => $doctor->nama, 'email' => $akun['email'], 'password' => $akun['password'], 'role' => 'dokter', 'doctor_id' => $doctor->id]);
            }

            return $doctor;
        });

        $pesan = 'Dokter '.$doctor->nama.' berhasil ditambahkan'.($akun['email'] ? ' beserta akun loginnya.' : '. Akun login belum dibuat.');

        return redirect()->route('admin.doctors.index')->with('success', $pesan);
    }

    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.form', ['item' => $doctor, 'akun' => $doctor->akun, 'jenisList' => $this->jenisList()]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $akunLama = $doctor->akun;
        $data = $this->validasi($request);
        $akun = $this->validasiAkun($request, $akunLama);
        $baru = $this->simpanGambar($request, 'doctors');
        if ($baru || $request->boolean('hapus_gambar')) {
            $this->hapusGambar($doctor->gambar);
            $data['gambar'] = $baru;
        }

        DB::transaction(function () use ($doctor, $data, $akun, $akunLama) {
            $data['bidang'] = $this->tentukanBidang($data);
            $doctor->update(Arr::only($data, self::KOLOM_DOKTER));

            if ($akunLama) {
                // Nama akun mengikuti nama dokter. Kata sandi hanya berubah bila diisi.
                $ubah = ['name' => $doctor->nama];
                if ($akun['email']) {
                    $ubah['email'] = $akun['email'];
                }
                if ($akun['password']) {
                    $ubah['password'] = $akun['password'];
                }
                $akunLama->update($ubah);
            } elseif ($akun['email']) {
                User::create(['name' => $doctor->nama, 'email' => $akun['email'], 'password' => $akun['password'], 'role' => 'dokter', 'doctor_id' => $doctor->id]);
            }
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        DB::transaction(function () use ($doctor) {
            // Akun login dokter ikut dihapus agar tidak tersisa akun dokter tanpa profil.
            User::where('doctor_id', $doctor->id)->where('role', 'dokter')->delete();
            $this->hapusGambar($doctor->gambar);
            $doctor->delete();
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Dokter dihapus.');
    }

    private function jenisList()
    {
        return JenisDokter::with('bidang')->orderBy('urutan')->orderBy('nama')->get();
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'spesialis' => ['required', 'string', 'max:120'],
            'ikon' => ['nullable', Rule::in(array_keys(Doctor::IKON))],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'bidang' => ['required_without:bidang_baru', 'nullable', Rule::in(BidangDokter::pluck('slug')->all())],
            'bidang_baru' => ['nullable', 'string', 'max:40'],
            'bidang_baru_jenis' => ['required_with:bidang_baru', 'nullable', 'string', 'exists:jenis_dokter,id'],
            'durasi_menit' => ['required', 'integer', 'in:15,20,30,45,60'],
            'biaya' => ['required', 'integer', 'min:0', 'max:10000000'],
            'gambar' => $this->aturanGambar(),
            'hapus_gambar' => ['nullable', 'boolean'],
        ] + $this->aturanFokus(), [], ['bidang_baru' => 'bidang baru', 'bidang_baru_jenis' => 'jenis untuk bidang baru']);

        $data['ikon'] = $data['ikon'] ?: 'stethoscope';

        $data['aktif'] = $request->boolean('aktif');
        // Kolom jadwal (teks ringkas lama) masih NOT NULL; isi kosong jika tidak diisi admin.
        $data['jadwal'] = $data['jadwal'] ?? '';

        return $this->fokusGambar($data);
    }

    // Akun login dokter. Email dan kata sandi dikosongkan bersama bila admin belum ingin membuat akun.
    private function validasiAkun(Request $request, ?User $akun): array
    {
        $ada = $akun !== null;
        $data = $request->validate([
            'akun_email' => ['nullable', 'email', 'max:190', Rule::unique('users', 'email')->ignore($akun?->id)],
            'akun_password' => [$ada ? 'nullable' : 'required_with:akun_email', 'nullable', 'string', 'min:8', 'max:100'],
        ], [
            'akun_email.unique' => 'Email ini sudah dipakai akun lain.',
            'akun_password.required_with' => 'Isi kata sandi (minimal 8 karakter) untuk membuat akun dokter.',
        ], ['akun_email' => 'email akun', 'akun_password' => 'kata sandi akun']);

        if (! $ada && ! empty($data['akun_password']) && empty($data['akun_email'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['akun_email' => 'Isi email untuk membuat akun dokter.']);
        }

        return ['email' => $data['akun_email'] ?? null, 'password' => $data['akun_password'] ?? null];
    }

    // Bila admin mengisi "bidang baru", bidang itu dibuat di jenis yang dipilih dan langsung dipakai dokter ini.
    private function tentukanBidang(array $data): string
    {
        $nama = trim((string) ($data['bidang_baru'] ?? ''));
        if ($nama === '') {
            return $data['bidang'];
        }

        $jenisId = (int) $data['bidang_baru_jenis'];
        $b = BidangDokter::create([
            'jenis_dokter_id' => $jenisId,
            'slug' => $this->slugUnik($nama, BidangDokter::class),
            'nama' => $nama,
            'urutan' => (int) BidangDokter::where('jenis_dokter_id', $jenisId)->max('urutan') + 1,
            'aktif' => true,
        ]);

        return $b->slug;
    }
}

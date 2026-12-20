<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'items' => User::query()->when(Schema::hasColumn('users', 'dihapus_at'), fn ($q) => $q->whereNull('dihapus_at'))->orderBy('name')->get(),
            'doctors' => Doctor::orderBy('nama')->get(),
        ]);
    }

    // Membuat akun petugas loket. Akun langsung masuk lewat Portal Staf tanpa perlu mendaftar sebagai pasien dulu.
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'telepon' => User::normalisasiTelepon($data['telepon'] ?? null),
            'password' => $data['password'],
            'role' => 'petugas',
        ]);

        return back()->with('success', 'Akun petugas '.$data['name'].' dibuat. Petugas masuk lewat Portal Staf.');
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
            'doctor_id' => ['nullable', 'string', 'exists:doctors,id'],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Anda tidak dapat mencabut akses admin dari akun sendiri.']);
        }
        if ($data['role'] === 'dokter' && empty($data['doctor_id'])) {
            return back()->withErrors(['doctor_id' => 'Pilih profil dokter untuk peran Dokter.']);
        }

        $user->update([
            'role' => $data['role'],
            'doctor_id' => $data['role'] === 'dokter' ? $data['doctor_id'] : null,
        ]);

        return back()->with('success', 'Peran '.$user->name.' diubah menjadi '.User::PERAN[$data['role']].'.');
    }
}

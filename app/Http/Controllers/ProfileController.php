<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImages;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    use HandlesImages;

    public function index(Request $request)
    {
        return view('profil.index', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => $this->aturanGambar(),
            'hapus_avatar' => ['nullable', 'boolean'],
        ]);

        $baru = $this->simpanGambar($request, 'avatars', 'avatar');
        if ($baru || $request->boolean('hapus_avatar')) {
            $this->hapusGambar($user->avatar);
            $data['avatar'] = $baru;
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'avatar' => $data['avatar'] ?? $user->avatar,
        ]);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_sekarang' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Kata sandi berhasil diganti.');
    }
}

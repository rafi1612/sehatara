<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Notifikasi untuk peran staf. Pasien memakai AkunController; staf sebelumnya tidak punya halaman ini,
// sehingga notifikasi dokter dan apoteker tersimpan tetapi tidak pernah terlihat.
class NotifikasiStafController extends Controller
{
    public function index(Request $request)
    {
        return view('staf.notifikasi', [
            'items' => $request->user()->notifications()->latest()->take(100)->get(),
        ]);
    }

    public function baca(Request $request, string $id)
    {
        $notifikasi = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notifikasi->markAsRead();

        $url = $notifikasi->data['url'] ?? null;

        return $url ? redirect()->to($url) : redirect()->route('staf.notifikasi');
    }

    public function semua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi sudah ditandai dibaca.');
    }
}

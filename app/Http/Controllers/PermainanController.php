<?php

namespace App\Http\Controllers;

class PermainanController extends Controller
{
    public function index()
    {
        return view('permainan.index', [
            'jumlahKuis' => count(config('games.kuis')),
            'jumlahPasangan' => count(config('games.cocokkan')),
            'jumlahTts' => count(config('permainan.tts.clues.mendatar', [])) + count(config('permainan.tts.clues.menurun', [])),
        ]);
    }

    public function kuis()
    {
        return view('permainan.kuis', ['soal' => config('games.kuis')]);
    }

    public function tekaTeki()
    {
        return view('permainan.teka-teki', ['tts' => config('permainan.tts')]);
    }

    public function cocokkan()
    {
        return view('permainan.cocokkan', ['pasangan' => config('games.cocokkan')]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SaranController extends Controller
{
    public function index(Request $request)
    {
        $olahraga = config('sehatku.olahraga');
        $tujuan = array_key_exists($request->query('tujuan'), $olahraga) ? $request->query('tujuan') : null;
        $level = $request->query('level') === 'menengah' ? 'menengah' : 'pemula';

        return view('saran.index', [
            'olahraga' => $olahraga,
            'tujuan' => $tujuan,
            'level' => $level,
            'keluhanObat' => config('sehatku.keluhan_obat'),
        ]);
    }
}

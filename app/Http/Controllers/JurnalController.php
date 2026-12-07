<?php

namespace App\Http\Controllers;

use App\Services\PubMedService;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function index(Request $request, PubMedService $pubmed)
    {
        $q = trim((string) $request->query('q', ''));
        $halaman = max(1, min(500, (int) $request->query('halaman', 1)));
        $hasil = $q !== '' ? $pubmed->cari($q, $halaman) : null;

        return view('jurnal.index', compact('q', 'halaman', 'hasil'));
    }
}

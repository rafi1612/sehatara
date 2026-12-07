<?php

namespace App\Http\Controllers;

use App\Services\PembaruanStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Dipanggil berkala oleh halaman yang sedang terbuka. Mengembalikan sidik jari data untuk peran yang sedang masuk.
class PembaruanController extends Controller
{
    public function __construct(private PembaruanStatus $status) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);

        return response()->json([
            'sig' => $this->status->sig($request->user(), $data['tanggal'] ?? null),
        ]);
    }
}

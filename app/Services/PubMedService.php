<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Mencari jurnal lewat API E-utilities milik NCBI (PubMed).
 * Hasil disimpan di cache selama 1 jam. Jika gagal, kembalikan ok=false.
 */
class PubMedService
{
    private const BASE = 'https://eutils.ncbi.nlm.nih.gov/entrez/eutils/';
    public const PER_HALAMAN = 20;

    public function cari(string $kata, int $halaman = 1): array
    {
        $kunci = 'pubmed:'.md5(mb_strtolower($kata).':'.$halaman);
        if ($hit = Cache::get($kunci)) {
            return $hit;
        }

        $hasil = $this->ambil($kata, $halaman);
        if ($hasil['ok']) {
            Cache::put($kunci, $hasil, 3600);
        }

        return $hasil;
    }

    private function ambil(string $kata, int $halaman): array
    {
        $gagal = ['ok' => false, 'total' => 0, 'items' => [], 'halaman' => $halaman];

        try {
            $search = Http::timeout(12)->get(self::BASE.'esearch.fcgi', [
                'db' => 'pubmed',
                'term' => $kata,
                'retmode' => 'json',
                'retstart' => ($halaman - 1) * self::PER_HALAMAN,
                'retmax' => self::PER_HALAMAN,
                'sort' => 'relevance',
                'tool' => 'sehatku',
            ])->throw()->json('esearchresult') ?? [];

            $total = (int) ($search['count'] ?? 0);
            $ids = array_values(array_filter($search['idlist'] ?? [], 'is_string'));
            if (! $ids) {
                return ['ok' => true, 'total' => $total, 'items' => [], 'halaman' => $halaman];
            }

            $ringkas = Http::timeout(12)->get(self::BASE.'esummary.fcgi', [
                'db' => 'pubmed',
                'id' => implode(',', $ids),
                'retmode' => 'json',
                'tool' => 'sehatku',
            ])->throw()->json('result') ?? [];

            $items = [];
            foreach ($ids as $id) {
                $d = $ringkas[$id] ?? null;
                if (! is_array($d)) {
                    continue;
                }
                $penulis = array_column($d['authors'] ?? [], 'name');
                $items[] = [
                    'judul' => trim(strip_tags((string) ($d['title'] ?? 'Tanpa judul'))),
                    'penulis' => implode(', ', array_slice($penulis, 0, 3)).(count($penulis) > 3 ? ' dkk.' : ''),
                    'jurnal' => (string) ($d['fulljournalname'] ?? $d['source'] ?? ''),
                    'tahun' => substr((string) ($d['pubdate'] ?? ''), 0, 4),
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/'.$id.'/',
                ];
            }

            return ['ok' => true, 'total' => $total, 'items' => $items, 'halaman' => $halaman];
        } catch (\Throwable $e) {
            Log::warning('Pencarian PubMed gagal: '.$e->getMessage());

            return $gagal;
        }
    }
}

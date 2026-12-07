<?php

namespace App\Services;

// Pembuat PDF sederhana tanpa pustaka tambahan: teks Helvetica, ukuran A4,
// pembungkusan baris otomatis, garis pemisah, dan nomor halaman.
class PdfWriter
{
    private const LEBAR = 595;
    private const TINGGI = 842;
    private const MARGIN = 50;
    private const BAWAH = 60;

    private array $halaman = [];
    private string $buf = '';
    private float $y;

    public function __construct()
    {
        $this->y = self::TINGGI - self::MARGIN;
    }

    public function judul(string $teks): void
    {
        $this->teks($teks, 18, true, 0, false, 8);
    }

    public function teks(string $teks, float $ukuran = 11, bool $tebal = false, float $menjorok = 0, bool $abu = false, float $spasiBawah = 0): void
    {
        $lebar = self::LEBAR - 2 * self::MARGIN - $menjorok;
        $perBaris = max(12, (int) floor($lebar / ($ukuran * ($tebal ? 0.56 : 0.5))));
        $tinggiBaris = $ukuran * 1.45;
        $warna = $abu ? '0.40 0.46 0.46 rg' : '0.05 0.13 0.13 rg';
        $font = $tebal ? 'F2' : 'F1';

        foreach ($this->bungkus($teks, $perBaris) as $baris) {
            $this->cekRuang($tinggiBaris);
            $this->y -= $tinggiBaris;
            $this->buf .= sprintf("%s BT /%s %.1f Tf %.1f %.1f Td (%s) Tj ET\n", $warna, $font, $ukuran, self::MARGIN + $menjorok, $this->y, $this->esc($baris));
        }
        $this->y -= $spasiBawah;
    }

    public function garis(): void
    {
        $this->cekRuang(14);
        $this->y -= 6;
        $this->buf .= sprintf("0.80 0.87 0.86 RG 0.6 w %.1f %.1f m %.1f %.1f l S\n", self::MARGIN, $this->y, self::LEBAR - self::MARGIN, $this->y);
        $this->y -= 8;
    }

    public function spasi(float $tinggi): void
    {
        $this->cekRuang($tinggi);
        $this->y -= $tinggi;
    }

    public function output(): string
    {
        $this->halaman[] = $this->buf;
        $n = count($this->halaman);

        $objek = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids ['.implode(' ', array_map(fn ($i) => (5 + 2 * $i).' 0 R', range(0, $n - 1))).'] /Count '.$n.' >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];

        foreach ($this->halaman as $i => $isi) {
            $footer = sprintf("0.40 0.46 0.46 rg BT /F1 9 Tf %.1f 28 Td (%s) Tj ET\n", self::LEBAR - self::MARGIN - 110, $this->esc('Halaman '.($i + 1).' dari '.$n));
            $aliran = $isi.$footer;
            $objek[5 + 2 * $i] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.(6 + 2 * $i).' 0 R >>';
            $objek[6 + 2 * $i] = '<< /Length '.strlen($aliran)." >>\nstream\n".$aliran.'endstream';
        }

        ksort($objek);
        $keluaran = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offset = [];
        foreach ($objek as $no => $isi) {
            $offset[$no] = strlen($keluaran);
            $keluaran .= "{$no} 0 obj\n{$isi}\nendobj\n";
        }

        $xref = strlen($keluaran);
        $total = count($objek) + 1;
        $keluaran .= "xref\n0 {$total}\n0000000000 65535 f \n";
        for ($no = 1; $no < $total; $no++) {
            $keluaran .= sprintf("%010d 00000 n \n", $offset[$no]);
        }
        $keluaran .= "trailer\n<< /Size {$total} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";

        return $keluaran;
    }

    private function cekRuang(float $butuh): void
    {
        if ($this->y - $butuh < self::BAWAH) {
            $this->halamanBaru();
        }
    }

    private function halamanBaru(): void
    {
        $this->halaman[] = $this->buf;
        $this->buf = '';
        $this->y = self::TINGGI - self::MARGIN;
    }

    private function bungkus(string $teks, int $perBaris): array
    {
        $hasil = [];
        foreach (preg_split('/\R/u', trim($teks)) ?: [''] as $paragraf) {
            $kata = preg_split('/\s+/u', trim($paragraf), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if (! $kata) {
                $hasil[] = '';

                continue;
            }

            $baris = '';
            foreach ($kata as $k) {
                while (mb_strlen($k) > $perBaris) {
                    if ($baris !== '') {
                        $hasil[] = $baris;
                        $baris = '';
                    }
                    $hasil[] = mb_substr($k, 0, $perBaris);
                    $k = mb_substr($k, $perBaris);
                }
                $calon = $baris === '' ? $k : $baris.' '.$k;
                if (mb_strlen($calon) > $perBaris) {
                    $hasil[] = $baris;
                    $baris = $k;
                } else {
                    $baris = $calon;
                }
            }
            if ($baris !== '') {
                $hasil[] = $baris;
            }
        }

        return $hasil;
    }

    private function esc(string $teks): string
    {
        $teks = mb_convert_encoding($teks, 'Windows-1252', 'UTF-8');

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $teks);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasUlids;

    protected $fillable = ['judul', 'url', 'video_id', 'ringkasan', 'kelompok', 'tag', 'peninjau', 'durasi_menit'];

    /** Mengambil ID video dari tautan YouTube (watch, youtu.be, embed, atau shorts). */
    public static function ambilId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function thumbnail(): string
    {
        return 'https://i.ytimg.com/vi/'.$this->video_id.'/hqdefault.jpg';
    }

    public function embed(): string
    {
        return 'https://www.youtube-nocookie.com/embed/'.$this->video_id;
    }

    public function tautanAsli(): string
    {
        return 'https://www.youtube.com/watch?v='.$this->video_id;
    }

    public function namaKelompok(): string
    {
        return Article::KELOMPOK[$this->kelompok] ?? 'Dewasa';
    }
}

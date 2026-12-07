<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

// Notifikasi di dalam aplikasi (tabel notifications). Dibaca dari dashboard masing-masing peran.
class PerubahanStatus extends Notification
{
    public function __construct(
        public string $judul,
        public string $pesan,
        public ?string $url = null,
        public string $jenis = 'info',
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return ['judul' => $this->judul, 'pesan' => $this->pesan, 'url' => $this->url, 'jenis' => $this->jenis];
    }
}

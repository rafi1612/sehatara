<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Janji yang lewat tanpa check-in menjadi tidak hadir, dan pengingat satu jam sebelum jadwal.
// Dijalankan oleh cron: * * * * * cd /ruang/proyek && php artisan schedule:run
Schedule::command('konsultasi:tandai-tidak-hadir')->everyTenMinutes()->withoutOverlapping();
Schedule::command('konsultasi:kirim-pengingat')->everyTenMinutes()->withoutOverlapping();

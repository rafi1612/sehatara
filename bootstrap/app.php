<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Cookie sesi terpisah per portal (pasien, staf, admin). Harus sebelum StartSession.
        $middleware->web(prepend: [\App\Http\Middleware\SesiPerPortal::class]);

        // Notifikasi Midtrans datang dari server mereka tanpa token CSRF. Keamanannya dari tanda tangan SHA512.
        $middleware->appendToGroup('web', \App\Http\Middleware\HentikanAkunNonaktif::class);
        // Mencatat setiap halaman yang dibuka (pengguna, IP, waktu) untuk Kunjungan situs di Admin.
        $middleware->appendToGroup('web', \App\Http\Middleware\CatatKunjungan::class);
        $middleware->validateCsrfTokens(except: ['pembayaran/notifikasi']);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'peran' => \App\Http\Middleware\EnsurePeran::class,
            'jaringan' => \App\Http\Middleware\EnsureIzinJaringan::class,
        ]);

        // Tujuan tamu yang belum masuk atau sesinya kedaluwarsa (mis. kata sandi berubah). Aplikasi ini tidak punya
        // rute bernama "login", jadi tiap area diarahkan ke halaman masuknya sendiri.
        $middleware->redirectGuestsTo(fn (Request $request) => match (true) {
            $request->is('admin', 'admin/*') => route('admin.masuk'),
            $request->is('staf', 'staf/*') => route('staf.masuk'),
            default => route('masuk'),
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

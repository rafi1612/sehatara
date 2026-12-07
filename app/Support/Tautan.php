<?php

namespace App\Support;

/**
 * Tautan ke beranda situs publik.
 *
 * Tidak memakai nama rute 'home', sehingga tetap berfungsi walaupun rute itu
 * tidak terdaftar pada instalasi tertentu. Hasilnya sama dengan \App\Support\Tautan::beranda():
 *   - mode satu host  : URL aplikasi saat ini, mis. http://127.0.0.1:8000/
 *   - mode tiga host  : host publik (SEHATKU_HOST_PUBLIK) dengan skema yang sama.
 */
class Tautan
{
    public static function beranda(): string
    {
        $host = config('sehatku.portal.host.publik');

        if (! $host) {
            return url('/');
        }

        $skema = request()->isSecure() ? 'https' : 'http';

        return "{$skema}://{$host}/";
    }
}

<?php

namespace App\Support;

/**
 * Tautan ke beranda situs publik.
 *
 * Hasilnya:
 *   - Jika situs dibuka dari host yang bukan host portal (mis. sehatara.my.id), tautan memakai akar situs ini: url('/').
 *     Ini mencegah tombol Beranda mengarah ke host lokal (mis. sehatku.test) yang tidak bisa diakses.
 *   - Mode tiga host (SEHATKU_HOST_PUBLIK/STAF/ADMIN diisi) dan sedang dibuka dari salah satu host portal:
 *     tautan memakai host publik dengan skema yang sama.
 */
class Tautan
{
    public static function beranda(): string
    {
        $publik = config('sehatku.portal.host.publik');

        if (! $publik) {
            return url('/');
        }

        $hostPortal = array_filter([
            config('sehatku.portal.host.publik'),
            config('sehatku.portal.host.staf'),
            config('sehatku.portal.host.admin'),
        ]);

        if (! in_array(request()->getHost(), $hostPortal, true)) {
            return url('/');
        }

        $skema = request()->isSecure() ? 'https' : 'http';

        return "{$skema}://{$publik}/";
    }
}

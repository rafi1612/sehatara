<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class TeleponTest extends TestCase
{
    public function test_berbagai_format_diseragamkan_ke_format_lokal(): void
    {
        $this->assertSame('081234567890', User::normalisasiTelepon('0812 3456 7890'));
        $this->assertSame('081234567890', User::normalisasiTelepon('+62 812-3456-7890'));
        $this->assertSame('081234567890', User::normalisasiTelepon('6281234567890'));
        $this->assertSame('081234567890', User::normalisasiTelepon('81234567890'));
    }

    public function test_kosong_menjadi_null(): void
    {
        $this->assertNull(User::normalisasiTelepon(null));
        $this->assertNull(User::normalisasiTelepon('   '));
    }

    public function test_masukan_dengan_huruf_dikembalikan_agar_ditolak_validasi(): void
    {
        $this->assertSame('0812abc', User::normalisasiTelepon('0812abc'));
    }
}

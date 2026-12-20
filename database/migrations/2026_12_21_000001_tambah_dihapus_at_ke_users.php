<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Menandai akun yang sudah dihapus pemiliknya. Baris akunnya tetap ada, tetapi identitasnya sudah dihapus.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'dihapus_at')) {
            Schema::table('users', function (Blueprint $t) {
                $t->timestamp('dihapus_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'dihapus_at')) {
            Schema::table('users', function (Blueprint $t) {
                $t->dropColumn('dihapus_at');
            });
        }
    }
};

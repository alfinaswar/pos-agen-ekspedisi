<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE `transaksis` MODIFY `BuktiBayar` TEXT NULL COMMENT 'Upload bukti pembayaran (single path lama atau JSON array)'");
        } else {
            Schema::table('transaksis', function (Blueprint $table) {
                $table->text('BuktiBayar')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE `transaksis` MODIFY `BuktiBayar` VARCHAR(255) NULL COMMENT 'Upload bukti pembayaran jika metode non-tunai'");
        } else {
            Schema::table('transaksis', function (Blueprint $table) {
                $table->string('BuktiBayar')->nullable()->change();
            });
        }
    }
};

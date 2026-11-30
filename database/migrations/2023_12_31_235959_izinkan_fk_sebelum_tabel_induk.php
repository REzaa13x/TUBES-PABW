<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Migrasi 2024_01_01_000001_create_admin_notifications_table membuat foreign key
 * ke tabel campaigns/donations/volunteers yang baru dibuat oleh migrasi sesudahnya.
 * Di MySQL hal itu hanya diizinkan bila FOREIGN_KEY_CHECKS=0, jadi pengecekan FK
 * dimatikan untuk sesi migrasi ini. Migrasi 2025_11_25_145809 menyalakannya lagi
 * (SET FOREIGN_KEY_CHECKS=1), dan sesi berakhir saat `artisan migrate` selesai.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }
    }

    public function down(): void
    {
    }
};

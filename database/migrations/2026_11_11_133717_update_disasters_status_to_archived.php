<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan status diarsipkan terlebih dahulu
        DB::statement("
            ALTER TABLE disasters
            MODIFY status ENUM('aktif', 'selesai', 'diarsipkan')
            NOT NULL DEFAULT 'aktif'
        ");

        // Ubah status lama selesai menjadi diarsipkan
        DB::table('disasters')
            ->where('status', 'selesai')
            ->update(['status' => 'diarsipkan']);
    }

    public function down(): void
    {
        // Kembalikan status diarsipkan menjadi selesai
        DB::table('disasters')
            ->where('status', 'diarsipkan')
            ->update(['status' => 'selesai']);

        DB::statement("
            ALTER TABLE disasters
            MODIFY status ENUM('aktif', 'selesai')
            NOT NULL DEFAULT 'aktif'
        ");
    }
};

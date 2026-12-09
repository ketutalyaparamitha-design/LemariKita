<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('bank_name')->nullable();
            $table->string('transfer_proof')->nullable();
            $table->string('receipt_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name',
                'transfer_proof',
                'receipt_image',
            ]);
        });
    }
};

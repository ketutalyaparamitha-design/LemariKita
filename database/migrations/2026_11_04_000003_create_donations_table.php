<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('disaster_id')->constrained()->cascadeOnDelete();
            $table->enum('donation_type', ['dana', 'pakaian']);
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('clothing_type')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('recipient_name');
            $table->text('recipient_address');
            $table->string('recipient_phone', 30);
            $table->string('proof_image')->nullable();
            $table->enum('status', ['menunggu', 'diverifikasi', 'diproses', 'dikirim', 'selesai', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

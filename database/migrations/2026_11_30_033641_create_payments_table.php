<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi dengan pengguna
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Informasi transaksi
            $table->string('transaction_code')->unique();
            $table->unsignedBigInteger('amount');
            $table->string('payment_method')->default('sandbox');

            // Status pembayaran
            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'cancelled',
            ])->default('pending');

            // Waktu pembayaran berhasil
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
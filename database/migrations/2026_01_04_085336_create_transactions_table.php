<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // RELASI KE BOOKING
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // TOTAL BAYAR
            $table->decimal('amount', 12, 2)->default(0);

            // METODE PEMBAYARAN
            $table->string('payment_method')->default('cash');
            // contoh: cash, transfer, qris

            // STATUS PEMBAYARAN
            $table->string('status')->default('unpaid');
            // unpaid | paid | refunded

            // WAKTU BAYAR
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
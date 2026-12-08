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
        Schema::create('laporan_transaksi', function (Blueprint $table) {
            $table->string('id_trans', 15)->primary();

            $table->string('id_booking', 10)->unique();
            $table->string('username', 20);

            $table->bigInteger('pemasukan');
            $table->string('soft_file', 255)->nullable();
            $table->date('tanggal');
            $table->enum('status', ['success', 'failed']);
            $table->text('notes')->nullable();

            // Relasi ke Booking
            $table->foreign('id_booking')
                  ->references('id_booking')
                  ->on('bookings');

            // Relasi ke Pengguna
            $table->foreign('username')
                  ->references('username')
                  ->on('pengguna');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_transaksi');
    }
};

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
        Schema::create('events', function (Blueprint $table) {
            $table->string('id_event', 7)->primary();

            $table->date('tanggal');

            $table->time('waktu_selesai');

            $table->string('username', 20);

            $table->enum('jenis_event', [
                'individu',
                'perusahaan',
                'fotografer'
            ]);

            $table->time('waktu');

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
        Schema::dropIfExists('events');
    }
};

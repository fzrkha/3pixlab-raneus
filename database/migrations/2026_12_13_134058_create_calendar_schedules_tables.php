<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lapis 1: Pengaturan jam ketersediaan global 1 bulan penuh
        Schema::create('monthly_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('bulan', 7)->unique(); // Format: YYYY-MM (contoh: 2026-10)
            $table->json('jam_tersedia');         // Contoh: ["10:00", "13:00", "16:00"]
            $table->timestamps();
        });

        // Lapis 2: Pengaturan batch per hari & status libur (menimpa Lapis 1)
        Schema::create('daily_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->boolean('is_libur')->default(false);
            $table->json('jam_tersedia')->nullable(); // Null jika is_libur = true
            $table->timestamps();
        });

        // Tambahan kolom nama_event (opsional) pada tabel events
        Schema::table('events', function (Blueprint $table) {
            $table->string('nama_event', 100)->nullable()->after('id_event');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('nama_event');
        });
        Schema::dropIfExists('daily_schedules');
        Schema::dropIfExists('monthly_schedules');
    }
};
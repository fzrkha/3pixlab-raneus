<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('req_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('req_bookings', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('req_bookings', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'nama_event')) {
                $table->string('nama_event', 100)->nullable()->after('id_event');
            }
            if (!Schema::hasColumn('events', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('req_bookings', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['tanggal_selesai']);
        });
    }
};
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
        Schema::create('req_bookings', function (Blueprint $table) {
            $table->string('id_reqbook', 7)->primary();
            $table->string('invoice', 255)->unique();
            $table->string('nama', 100);
            $table->string('email', 255);
            $table->string('no_telp', 16);
            $table->text('alamat')->nullable();
            $table->date('tanggal');
            $table->time('waktu');
            $table->bigInteger('dp_nominal');

            $table->string('id_package', 6);

            $table->enum('status', ['request', 'response']);
            $table->date('created_at');

            $table->foreign('id_package')
                  ->references('id_package')
                  ->on('packages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('req_bookings');
    }
};

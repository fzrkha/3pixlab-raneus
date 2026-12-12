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
        Schema::create('bookings', function (Blueprint $table) {
            $table->string('id_booking', 10)->primary();

            $table->string('id_reqbook', 7)->unique();
            $table->string('username', 20);

            $table->text('response');
            $table->enum('status', ['accepted', 'declined']);
            $table->enum('status1', ['ongoing', 'cleared']);

            $table->foreign('id_reqbook')
                  ->references('id_reqbook')
                  ->on('req_bookings');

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
        Schema::dropIfExists('bookings');
    }
};

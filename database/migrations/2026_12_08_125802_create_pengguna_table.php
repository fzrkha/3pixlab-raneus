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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->string('username', 20)->primary();
            $table->string('profile', 255);
            $table->string('nama', 100);
            $table->string('password', 255);
            $table->string('email', 255)->unique();
            $table->string('no_telp', 16)->unique();
            $table->text('alamat');
            $table->enum('level', ['superadmin', 'admin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};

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
        Schema::create('packages', function (Blueprint $table) {
            $table->string('id_package', 6)->primary();

            $table->string('username', 20);

            $table->string('pict_package', 255);
            $table->string('package', 255)->unique();
            $table->text('desc_package');
            $table->integer('price');
            $table->enum('status', ['available', 'unavailable']);
            $table->string('code', 10)->nullable();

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
        Schema::dropIfExists('packages');
    }
};

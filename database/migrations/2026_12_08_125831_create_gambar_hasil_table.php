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
        Schema::create('gambar_hasil', function (Blueprint $table) {
            $table->string('id_pict', 6)->primary();
            $table->string('pict', 255);
            $table->text('alt');

            $table->string('id_package', 6);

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
        Schema::dropIfExists('gambar_hasil');
    }
};

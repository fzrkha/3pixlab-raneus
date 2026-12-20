<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('qris_image')->nullable();
            $table->text('qris_payload');
            $table->string('merchant_name')->nullable();
            $table->string('merchant_city')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::table('req_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('req_bookings', 'bukti_transfer')) {
                $table->string('bukti_transfer')->nullable()->after('dp_nominal');
            }
            if (!Schema::hasColumn('req_bookings', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('bukti_transfer');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');

        Schema::table('req_bookings', function (Blueprint $table) {
            $table->dropColumn(['bukti_transfer', 'paid_at']);
        });
    }
};
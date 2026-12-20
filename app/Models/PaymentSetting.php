<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $table = 'payment_settings';

    protected $fillable = [
        'qris_image',
        'qris_payload',
        'merchant_name',
        'merchant_city',
        'updated_by',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlySchedule extends Model
{
    protected $table = 'monthly_schedules';

    protected $fillable = [
        'bulan',
        'jam_tersedia',
    ];

    protected $casts = [
        'jam_tersedia' => 'array',
    ];
}
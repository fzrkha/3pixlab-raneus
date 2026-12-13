<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySchedule extends Model
{
    protected $table = 'daily_schedules';

    protected $fillable = [
        'tanggal',
        'is_libur',
        'jam_tersedia',
    ];

    protected $casts = [
        'is_libur' => 'boolean',
        'jam_tersedia' => 'array',
    ];
}
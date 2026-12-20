<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReqBooking extends Model
{
    protected $table = 'req_bookings';
    protected $primaryKey = 'id_reqbook';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_reqbook',
        'invoice',
        'nama',
        'email',
        'no_telp',
        'alamat',
        'latitude',
        'longitude',
        'tanggal',
        'waktu',
        'dp_nominal',
        'bukti_transfer',
        'paid_at',
        'id_package',
        'status',
        'created_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class, 'id_package', 'id_package');
    }

    public function booking()
    {
        return $this->hasOne(Booking::class, 'id_reqbook', 'id_reqbook');
    }
}
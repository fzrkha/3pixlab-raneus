<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id_booking';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_booking',
        'id_reqbook',
        'username',
        'response',
        'status',
        'status1'
    ];

    public function reqBooking()
    {
        return $this->belongsTo(ReqBooking::class, 'id_reqbook', 'id_reqbook');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'username', 'username');
    }

    public function laporanTransaksi()
    {
        return $this->hasOne(LaporanTransaksi::class, 'id_booking', 'id_booking');
    }
}

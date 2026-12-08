<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $table = 'packages';
    protected $primaryKey = 'id_package';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_package',
        'username',
        'pict_package',
        'package',
        'desc_package',
        'price',
        'status',
        'code'
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'username', 'username');
    }

    public function gambarHasil()
    {
        return $this->hasMany(GambarHasil::class, 'id_package', 'id_package');
    }

    public function reqBookings()
    {
        return $this->hasMany(ReqBooking::class, 'id_package', 'id_package');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'username';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'profile',
        'nama',
        'password',
        'email',
        'no_telp',
        'alamat',
        'level'
    ];

    protected $hidden = [
        'password'
    ];

    public function packages()
    {
        return $this->hasMany(Package::class, 'username', 'username');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'username', 'username');
    }

    public function laporanTransaksi()
    {
        return $this->hasMany(LaporanTransaksi::class, 'username', 'username');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'username', 'username');
    }
}

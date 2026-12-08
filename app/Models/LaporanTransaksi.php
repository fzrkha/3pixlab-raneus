<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanTransaksi extends Model
{
    protected $table = 'laporan_transaksi';
    protected $primaryKey = 'id_trans';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_trans',
        'id_booking',
        'username',
        'pemasukan',
        'soft_file',
        'tanggal',
        'status',
        'notes'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id_booking');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'username', 'username');
    }
}

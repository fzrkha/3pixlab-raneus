<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GambarHasil extends Model
{
    protected $table = 'gambar_hasil';
    protected $primaryKey = 'id_pict';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_pict',
        'pict',
        'alt',
        'id_package'
    ];

    public function package()
    {
        return $this->belongsTo(Package::class, 'id_package', 'id_package');
    }
}

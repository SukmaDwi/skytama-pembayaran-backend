<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = [
        'kode_pelanggan',
        'nama',
        'nomor_hp',
        'alamat',
        'wilayah_id',
        'paket_id',
        'is_active'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}

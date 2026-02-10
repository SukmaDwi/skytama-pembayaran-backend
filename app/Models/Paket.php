<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'pakets';

    protected $fillable = [
        'kecepatan',
        'harga'
    ];

    public function pelanggan()
    {
        return $this->hasMany(Pelanggan::class);
    }
}

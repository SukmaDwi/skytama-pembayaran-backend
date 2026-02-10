<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayahs';

    protected $fillable = [
        'kode',
        'nama'
    ];
    // relasi (nanti kepakai)
    public function pelanggan()
    {
        return $this->hasMany(Pelanggan::class);
    }
}

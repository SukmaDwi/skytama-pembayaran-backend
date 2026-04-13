<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
    'pelanggan_id',
    'periode',
    'nominal',
    'jumlah_bayar',
    'status',
    'metode_bayar',
    'jatuh_tempo',
    'tanggal_bayar',
    'kode_invoice'
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

        public function payments()
    {
        return $this->hasMany(Payment::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id',
        'jumlah',
        'metode',
        'tanggal_bayar',
        'sisa_setelah_bayar'

    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}

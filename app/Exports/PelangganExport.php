<?php

namespace App\Exports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PelangganExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pelanggan::with(['wilayah', 'paket'])->get()->map(function($p){
            return [
                'kode_pelanggan' => $p->kode_pelanggan,
                'nama' => $p->nama,
                'nomor_hp' => $p->nomor_hp,
                'alamat' => $p->alamat,
                'wilayah' => $p->wilayah->nama ?? null,
                'paket' => $p->paket->harga ?? null,
                'is_active' => $p->is_active
            ];
        });
    }

    public function headings(): array
    {
        return ['kode_pelanggan','nama','nomor_hp','alamat','wilayah','paket','is_active'];
    }
}

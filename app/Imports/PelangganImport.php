<?php

namespace App\Imports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PelangganImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Cari pelanggan berdasarkan kode_pelanggan
        $existing = Pelanggan::where('kode_pelanggan', $row['kode_pelanggan'])->first();
        
        if ($existing) {
            // Update data jika sudah ada
            $existing->update([
                'nama' => $row['nama'],
                'nomor_hp' => $row['nomor_hp'],
                'alamat' => $row['alamat'],
                'wilayah_id' => $row['wilayah_id'],
                'paket_id' => $row['paket_id'],
                'is_active' => $row['is_active'] ?? 1,
            ]);
            return null; // jangan buat row baru
        }

        // Kalau belum ada, buat baru
        return new Pelanggan([
            'kode_pelanggan' => $row['kode_pelanggan'],
            'nama' => $row['nama'],
            'nomor_hp' => $row['nomor_hp'],
            'alamat' => $row['alamat'],
            'wilayah_id' => $row['wilayah_id'],
            'paket_id' => $row['paket_id'],
            'is_active' => $row['is_active'] ?? 1,
        ]);
    }
}

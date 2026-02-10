<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Wilayah;

class PelangganController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Pelanggan::with(['wilayah', 'paket'])->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nomor_hp' => 'required|string',
            'alamat' => 'required|string',
            'wilayah_id' => 'required|exists:wilayahs,id',
            'paket_id' => 'nullable|exists:pakets,id',
            'is_active' => 'boolean'
        ]);

         // ambil wilayah
        $wilayah = Wilayah::findOrFail($request->wilayah_id);
        $kodeWilayah = $wilayah->kode; // BDG, CBN

        // cari pelanggan terakhir di wilayah tsb
        $lastPelanggan = Pelanggan::where('wilayah_id', $wilayah->id)
            ->orderBy('id', 'desc')
            ->first();

        $nomorUrut = $lastPelanggan
            ? intval(substr($lastPelanggan->kode_pelanggan, -4)) + 1
            : 1;

        $kodePelanggan = $kodeWilayah . '-' . str_pad($nomorUrut, 4, '0', STR_PAD_LEFT);

        Pelanggan::create([
            'kode_pelanggan' => $kodePelanggan,
            'nama' => $request->nama,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'wilayah_id' => $request->wilayah_id,
            'paket_id' => $request->paket_id,
            'is_active' => $request->is_active ?? true
        ]);

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan'
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update($request->all());

        return response()->json([
            'message' => 'Pelanggan berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Pelanggan::destroy($id);

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ]);
    }
}

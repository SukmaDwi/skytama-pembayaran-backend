<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wilayah;

class WilayahController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Wilayah::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:wilayahs,kode',
            'nama' => 'required',
        ]);

        Wilayah::create([
            'kode' => strtoupper($request->kode),
            'nama' => $request->nama,
        ]);

        return response()->json([
            'message' => 'Wilayah berhasil ditambahkan'
        ]);
    }


    public function update(Request $request, $id)
    {
        Wilayah::findOrFail($id)->update($request->all());
        return response()->json(['message'=>'updated']);
    }

    public function destroy($id)
    {
        Wilayah::destroy($id);
        return response()->json(['message'=>'deleted']);
    }
}

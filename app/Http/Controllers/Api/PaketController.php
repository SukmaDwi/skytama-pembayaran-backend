<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Paket::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kecepatan' => 'required',
            'harga' => 'required|numeric'
        ]);

        Paket::create([
            'kecepatan' => $request->kecepatan,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Paket berhasil ditambahkan'
        ]);
    }


    public function update(Request $request, $id)
    {
        Paket::findOrFail($id)->update($request->all());
        return response()->json(['message'=>'updated']);
    }

    public function destroy($id)
    {
        Paket::destroy($id);
        return response()->json(['message'=>'deleted']);
    }

}

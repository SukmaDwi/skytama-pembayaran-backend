<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r, $id)
    {
        $invoice = Invoice::findOrFail($id);

        Payment::create([
            'invoice_id' => $invoice->id,
            'nominal_bayar' => $r->nominal,
            'tanggal_bayar' => today(),
            'metode' => $r->metode ?? 'cash'
        ]);

        $invoice->update(['status' => 'lunas']);

        return ['message' => 'Pembayaran berhasil'];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

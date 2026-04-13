<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    
    public function store(Request $r, $id)
    {
        $r->validate([
            'nominal' => 'required|integer|min:1',
            'metode' => 'required|in:cash,transfer'
        ]);

        DB::transaction(function () use ($r, $id) {

            $invoice = Invoice::lockForUpdate()->findOrFail($id);

            $totalSebelumnya = $invoice->jumlah_bayar;

            $totalSetelahBayar = $totalSebelumnya + $r->nominal;

            if ($totalSetelahBayar > $invoice->nominal) {
                abort(422, 'Pembayaran melebihi tagihan');
            }

            $sisaSetelahBayar = $invoice->nominal - $totalSetelahBayar;

            // UPDATE INVOICE DULU
            $invoice->jumlah_bayar = $totalSetelahBayar;
            $invoice->status = $sisaSetelahBayar == 0 ? 'lunas' : 'sebagian';
            $invoice->save();

            // BARU SIMPAN PAYMENT SNAPSHOT
            Payment::create([
                'invoice_id' => $invoice->id,
                'jumlah' => $r->nominal,
                'metode' => $r->metode,
                'tanggal_bayar' => now(),
                'sisa_setelah_bayar' => $sisaSetelahBayar
            ]);
        });

        return response()->json([
            'message' => 'Pembayaran berhasil'
        ]);
    }

}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * List semua invoice
     */
    public function index()
    {
        $data = Invoice::with(['pelanggan.wilayah','pelanggan.paket'])
            ->orderBy('periode','desc')
            ->get()
            ->map(function ($inv) {
                $inv->sisa_tagihan = $inv->nominal - $inv->jumlah_bayar;

                $inv->tunggakan_sebelumnya = Invoice::where('pelanggan_id', $inv->pelanggan_id)
                    ->where('periode', '<', $inv->periode)
                    ->whereIn('status', ['belum','sebagian'])
                    ->sum(DB::raw('nominal - jumlah_bayar'));

                return $inv;
            });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'periode' => 'required|string'
        ]);

        $pelanggan = Pelanggan::with('paket')->findOrFail($request->pelanggan_id);

        if (!$pelanggan->paket) {
            return response()->json(['message' => 'Pelanggan belum punya paket'], 422);
        }

        $cek = Invoice::where('pelanggan_id', $pelanggan->id)
            ->where('periode', $request->periode)
            ->first();

        if ($cek) {
            return response()->json(['message' => 'Invoice periode ini sudah ada'], 422);
        }

        $invoice = Invoice::create([
            'pelanggan_id' => $pelanggan->id,
            'periode' => $request->periode,
            'nominal' => $pelanggan->paket->harga,
            'jumlah_bayar' => 0,
            'status' => 'belum',
            'jatuh_tempo' => now()->addDays(10),
            'kode_invoice' => 'INV-' . strtoupper(Str::random(6))
        ]);

        return response()->json([
            'message' => 'Invoice berhasil dibuat',
            'data' => $invoice
        ], 201);
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:cash,transfer'
        ]);

        $invoice = Invoice::findOrFail($id);
        $sisaBayar = $request->jumlah_bayar;

        $invoices = Invoice::where('pelanggan_id', $invoice->pelanggan_id)
            ->whereIn('status', ['belum','sebagian'])
            ->orderBy('periode','asc') // FIFO
            ->get();

        foreach ($invoices as $inv) {
            if ($sisaBayar <= 0) break;

            $sisa = $inv->nominal - $inv->jumlah_bayar;

            if ($sisaBayar >= $sisa) {
                $inv->update([
                    'jumlah_bayar' => $inv->nominal,
                    'status' => 'lunas',
                    'metode_bayar' => $request->metode_bayar,
                    'tanggal_bayar' => now()
                ]);
                $sisaBayar -= $sisa;
            } else {
                $inv->update([
                    'jumlah_bayar' => $inv->jumlah_bayar + $sisaBayar,
                    'status' => 'sebagian',
                    'metode_bayar' => $request->metode_bayar
                ]);
                $sisaBayar = 0;
            }
        }

        return response()->json(['message' => 'Pembayaran berhasil']);
    }

    public function destroy($id)
    {
        Invoice::destroy($id);

        return response()->json([
            'message' => 'Invoice berhasil dihapus'
        ]);
    }

    /**
     * Cetak PDF
     */
    public function cetakPdf($id)
    {
        $invoice = Invoice::with([
            'pelanggan.wilayah',
            'pelanggan.paket'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice_struck', compact('invoice'))
            ->setPaper([0, 0, 200, 600]); // ukuran struk 58mm

        return $pdf->stream('Invoice-' . $invoice->kode_invoice . '.pdf');
    }
}

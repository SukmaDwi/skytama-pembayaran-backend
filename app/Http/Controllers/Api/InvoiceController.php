<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Pelanggan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{

    public function index(Request $request)
    {
        $query = Invoice::with(['pelanggan.wilayah','pelanggan.paket']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->bulan) {
            $query->where('periode', $request->bulan);
        }

        if ($request->search) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('wilayah')) {
            $query->whereHas('pelanggan.wilayah', function ($q) use ($request) {
                $q->where('id', $request->wilayah);
            });
        }

        $data = $query
            ->orderBy('periode','desc')
            ->paginate(10);

        // Tambah field sisa_tagihan tanpa merusak pagination
        $data->getCollection()->transform(function ($inv) {
            $inv->sisa_tagihan = $inv->nominal - $inv->jumlah_bayar;
            return $inv;
        });

        return response()->json($data);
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

        DB::transaction(function () use ($request, $id) {

            $invoiceAwal = Invoice::findOrFail($id);
            $sisaBayar = $request->jumlah_bayar;

            // Ambil semua invoice pelanggan yang belum lunas (FIFO)
            $invoices = Invoice::where('pelanggan_id', $invoiceAwal->pelanggan_id)
                ->whereIn('status', ['belum','sebagian'])
                ->orderBy('periode','asc')
                ->lockForUpdate()
                ->get();

            foreach ($invoices as $inv) {

                if ($sisaBayar <= 0) break;

                $sisaTagihan = $inv->nominal - $inv->jumlah_bayar;

                if ($sisaTagihan <= 0) continue;

                if ($sisaBayar >= $sisaTagihan) {

                    // LUNAS
                    $inv->jumlah_bayar += $sisaTagihan;
                    $inv->status = 'lunas';
                    $inv->save();

                    $sisaSetelahBayar = 0;

                    Payment::create([
                        'invoice_id' => $inv->id,
                        'jumlah' => $sisaTagihan,
                        'metode' => $request->metode_bayar,
                        'tanggal_bayar' => now(),
                        'sisa_setelah_bayar' => $sisaSetelahBayar
                    ]);

                    $sisaBayar -= $sisaTagihan;

                } else {

                    // SEBAGIAN
                    $inv->jumlah_bayar += $sisaBayar;
                    $inv->status = 'sebagian';
                    $inv->save();

                    $sisaSetelahBayar = $inv->nominal - $inv->jumlah_bayar;

                    Payment::create([
                        'invoice_id' => $inv->id,
                        'jumlah' => $sisaBayar,
                        'metode' => $request->metode_bayar,
                        'tanggal_bayar' => now(),
                        'sisa_setelah_bayar' => $sisaSetelahBayar
                    ]);

                    $sisaBayar = 0;
                }
            }
        });

        return response()->json([
            'message' => 'Pembayaran berhasil'
        ]);
    }

    public function destroy($id)
    {
        Invoice::destroy($id);

        return response()->json([
            'message' => 'Invoice berhasil dihapus'
        ]);
    }
    
    public function cetakStruk($id)
    {
        $payment = Payment::with([
            'invoice.pelanggan.wilayah',
            'invoice.pelanggan.paket'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.invoice_struck', compact('payment'))
            ->setPaper([0, 0, 200, 600]);

        return $pdf->stream(
            'Struk-'.$payment->id.'.pdf',
            ["Attachment" => false]
        );
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'pelanggan',
            'payments'
        ])->findOrFail($id);

        // Hitung sisa invoice sekarang
        $invoice->sisa_tagihan = $invoice->nominal - $invoice->jumlah_bayar;

        // Ambil semua invoice pelanggan
        $semuaInvoice = Invoice::where('pelanggan_id', $invoice->pelanggan_id)
            ->whereIn('status', ['belum','sebagian'])
            ->orderBy('periode', 'asc')
            ->get();

        $tunggakan = [];
        $totalTunggakan = 0;

        foreach ($semuaInvoice as $inv) {

            // Lewati invoice yang sedang dibuka
            if ($inv->id == $invoice->id) {
                continue;
            }

            $sisa = $inv->nominal - $inv->jumlah_bayar;

            if ($sisa > 0) {
                $tunggakan[] = [
                    'periode' => $inv->periode,
                    'sisa_tagihan' => $sisa
                ];

                $totalTunggakan += $sisa;
            }
        }

        $totalSemua = $invoice->sisa_tagihan + $totalTunggakan;

        return response()->json([
            'data' => $invoice,
            'tunggakan' => $tunggakan,
            'total_tunggakan' => $totalTunggakan,
            'total_semua' => $totalSemua
        ]);
    }

    public function updateNominal(Request $request, $id)
    {
        $request->validate([
            'nominal' => 'required|integer|min:0'
        ]);

        $invoice = Invoice::findOrFail($id);

        // Jangan boleh ubah kalau sudah lunas (opsional)
        if ($invoice->status === 'lunas') {
            return response()->json([
                'message' => 'Invoice sudah lunas, tidak bisa diubah'
            ], 422);
        }

        $invoice->nominal = $request->nominal;
        $invoice->save();

        return response()->json([
            'message' => 'Nominal berhasil diupdate',
            'data' => $invoice
        ]);
    }

    public function generate(Request $request)
    {
        $bulan = $request->bulan;
        $wilayah = $request->wilayah;

        $query = Pelanggan::query();

        if ($wilayah) {
            $query->where('wilayah_id', $wilayah);
        }

        $pelanggans = $query->get();

        foreach ($pelanggans as $pelanggan) {

            // CEK BIAR GA DOUBLE
            $exists = Invoice::where('pelanggan_id', $pelanggan->id)
                ->where('periode', $bulan)
                ->exists();

            if ($exists) continue;

            Invoice::create([
                'kode_invoice' => 'INV-' . time() . '-' . $pelanggan->id,
                'pelanggan_id' => $pelanggan->id,
                'periode' => $bulan,
                'nominal' => $pelanggan->paket_harga ?? 0,
                'status' => 'belum'
            ]);
        }

        return response()->json([
            'message' => 'Invoice berhasil digenerate'
        ]);
    }

}

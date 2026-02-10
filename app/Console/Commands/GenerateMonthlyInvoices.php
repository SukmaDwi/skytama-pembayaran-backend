<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateMonthlyInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-monthly-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pelanggan = Pelanggan::with('paket')->where('is_active', 1)->get();
        $periode = now()->format('Y-m');

        foreach ($pelanggan as $p) {
            Invoice::create([
                'pelanggan_id' => $p->id,
                'periode'      => $periode,
                'nominal'      => $p->paket->harga,
                'kode_invoice' => 'INV-' . now()->format('Ym') . '-' . $p->id . '-' . Str::random(4),
                'jatuh_tempo'  => now()->startOfMonth()->addDays(10)
            ]);
        }

        $this->info('Invoice bulanan berhasil dibuat.');
    }

}

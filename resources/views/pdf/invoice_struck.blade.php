<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $payment->invoice->kode_invoice }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 0;
        }
        .struk { width: 100%; padding: 2px; box-sizing: border-box; }
        .center { text-align: center; }
        .right { text-align: right; white-space: nowrap; }
        .bold { font-weight: bold; }
        hr { border: none; border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }
        .logo { max-width: 100px; margin: 0 auto 6px; display: block; }
    </style>
</head>
<body>

<div class="struk">

    <div class="center bold">
        <img src="{{ public_path('images/logo1.jpg') }}" class="logo"><br>
        Internet / Pembayaran
    </div>

    <div class="center">
        085785393012<br>
        {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d-m-Y H:i') }}
    </div>

    <hr>

    <table>
        <tr>
            <td width="55%">Kode</td>
            <td width="45%" class="right">
                {{ $payment->invoice->kode_invoice }}
            </td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">
                {{ $payment->invoice->pelanggan->nama }}
            </td>
        </tr>
        <tr>
            <td>Wilayah</td>
            <td class="right">
                {{ $payment->invoice->pelanggan->wilayah->nama ?? '-' }}
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td>Periode</td>
            <td class="right">
                {{ $payment->invoice->periode }}
            </td>
        </tr>
        <tr>
            <td>Paket</td>
            <td class="right">
                {{ $payment->invoice->pelanggan->paket->kecepatan ?? '-' }}
            </td>
        </tr>
        <tr>
            <td>Metode</td>
            <td class="right">
                {{ strtoupper($payment->metode) }}
            </td>
        </tr>
        <tr class="bold">
            <td>Dibayar</td>
            <td class="right">
                Rp {{ number_format($payment->jumlah,0,',','.') }}
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td>Tunggakan</td>
            <td class="right bold">
                Rp {{ number_format($payment->sisa_setelah_bayar ?? 0, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <hr>

    <div class="center">
        Terima kasih<br>
        Simpan struk ini sebagai bukti pembayaran yang sah.
    </div>

</div>

</body>
</html>

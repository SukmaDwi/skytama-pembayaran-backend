<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->kode_invoice }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 0;
        }

        .struk {
            width: 100%;
            padding: 2px;
            box-sizing: border-box;
        }

        .center { text-align: center; }
        .right {
            text-align: right;
            white-space: nowrap;
        }        
        .bold { font-weight: bold; }

        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            word-wrap: break-word;
        }
        .logo {
            max-width: 100px;
            margin: 0 auto 6px;
            display: block;
        }
    </style>
</head>
<body>

<div class="struk">
    <div class="center bold">
        <img src="{{ public_path('images/logo1.jpg') }}" class="logo"><br>
        Internet / Pembayaran<br>
        -----------------------
    </div>

    <div class="center">
        085785393012<br>
        {{ now()->format('d-m-Y H:i') }}
    </div>

    <hr>

    <table>
        <tr>
            <td width="55%">Kode</td>
            <td width="45%" class="right">{{ $invoice->kode_invoice }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ $invoice->pelanggan->nama }}</td>
        </tr>
        <tr>
            <td>Wilayah</td>
            <td class="right">{{ $invoice->pelanggan->wilayah->nama ?? '-' }}</td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td>Periode</td>
            <td class="right">{{ $invoice->periode }}</td>
        </tr>
        <tr>
            <td>Paket</td>
            <td class="right">{{ $invoice->pelanggan->paket->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Metode Bayar</td>
            <td class="right">{{ strtoupper($invoice->metode_bayar ?? '-') }}</td>
        </tr>
        <tr class="bold">
            <td>Total</td>
            <td class="right">
                Dibayar : Rp {{ number_format($invoice->jumlah_bayar,0,',','.') }} <br>
                Sisa : Rp {{ number_format($invoice->nominal - $invoice->jumlah_bayar,0,',','.') }}
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td>Status</td>
            <td class="right bold">
                {{ strtoupper($invoice->status) }}
            </td>
        </tr>
        <tr>
            <td>Tgl Bayar</td>
            <td class="right">
                {{ $invoice->tanggal_bayar
                    ? \Carbon\Carbon::parse($invoice->tanggal_bayar)->format('d-m-Y')
                    : '-' }}
            </td>
        </tr>
    </table>

    <hr>

    <div class="center">
        Terima kasih 🙏<br>
        Simpan struk ini sebagai bukti pembayaran yang sah.
    </div>

</div>

</body>
</html>

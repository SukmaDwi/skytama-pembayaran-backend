<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->kode_invoice }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            border: 1px solid #000;
            padding: 6px;
        }
        .right { text-align: right; }
    </style>
</head>
<body>

<div class="header">
    <h2>INVOICE PEMBAYARAN</h2>
    <strong>{{ $invoice->kode_invoice }}</strong>
</div>

<div class="box">
    <strong>Data Pelanggan</strong><br>
    Nama : {{ $invoice->pelanggan->nama }}<br>
    Alamat : {{ $invoice->pelanggan->alamat }}<br>
    Wilayah : {{ $invoice->pelanggan->wilayah->nama ?? '-' }}
</div>

<div class="box">
    <table>
        <tr>
            <th>Periode</th>
            <th>Paket</th>
            <th>Nominal</th>
        </tr>
        <tr>
            <td>{{ $invoice->periode }}</td>
            <td>{{ $invoice->pelanggan->paket->nama ?? '-' }}</td>
            <td class="right">
                Rp {{ number_format($invoice->nominal, 0, ',', '.') }}
            </td>
        </tr>
    </table>
</div>

<div class="box">
    Status : <strong>{{ strtoupper($invoice->status) }}</strong><br>
    Tanggal Bayar :
    {{ $invoice->tanggal_bayar ? \Carbon\Carbon::parse($invoice->tanggal_bayar)->format('d-m-Y') : '-' }}
</div>

<p style="text-align:center;margin-top:40px;">
    Terima kasih telah melakukan pembayaran
</p>

</body>
</html>

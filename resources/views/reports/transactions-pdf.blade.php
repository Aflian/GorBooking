<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h3>LAPORAN TRANSAKSI BOOKING GOR</h3>
<p>Tanggal Cetak: {{ now()->format('d M Y') }}</p>

<table>
    <thead>
        <tr>
            <th>Kode Booking</th>
            <th>Nama</th>
            <th>Lapangan</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($payments as $p)
        <tr>
            <td>{{ $p->booking->booking_code }}</td>
            <td>{{ $p->booking->customer_name }}</td>
            <td>{{ $p->booking->court->court_name }}</td>
            <td>Rp {{ number_format($p->amount) }}</td>
            <td>{{ strtoupper($p->payment_method) }}</td>
            <td>{{ $p->paid_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>

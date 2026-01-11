<!DOCTYPE html>
<html>
<head>
    <title>Booking Berhasil</title>
</head>
<body>
<h2>Booking Berhasil 🎉</h2>

<p>Kode Booking: <strong>{{ $booking->booking_code }}</strong></p>
<p>Nama: {{ $booking->customer_name }}</p>
<p>Lapangan: {{ $booking->court->court_name }}</p>
<p>Total: Rp {{ number_format($booking->total_price) }}</p>
<p>Status Pembayaran: {{ strtoupper($booking->payment_status) }}</p>

<p>Silakan lakukan pembayaran di kasir.</p>
</body>
</html>

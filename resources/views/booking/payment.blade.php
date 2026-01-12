<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Booking - {{ $booking->booking_code }}</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
   <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 40px;
            font-family: "Outfit", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;
        }
        
        .payment-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .header-section {
            background: linear-gradient(135deg, #2a9d8f 0%, #1d6f64 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .badge-booking {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1rem;
            padding: 8px 16px;
            border-radius: 50px;
        }
        
        .info-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .info-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #2a9d8f;
            font-weight: 600;
            color: #2a9d8f;
            padding: 15px 20px;
        }
        
        .info-card .card-body {
            padding: 25px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-weight: 500;
        }
        
        .info-value {
            color: #333;
            font-weight: 600;
        }
        
        .total-price {
            font-size: 1.8rem;
            color: #e63946;
            font-weight: 700;
        }
        
        .payment-method-card {
            border-left: 5px solid #2a9d8f;
            background-color: #f8fdff;
        }
        
        .bank-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            background-color: #f8f9fa;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .bank-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: #2a9d8f;
        }
        
        .bank-icon {
            font-size: 2rem;
            color: #2a9d8f;
            margin-right: 15px;
        }
        
        .qris-section {
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin: 25px 0;
        }
        
        .steps-section {
            background-color: #f0f7ff;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
        }
        
        .step-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .step-number {
            background-color: #2a9d8f;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .whatsapp-btn {
            background: linear-gradient(to right, #25D366, #128C7E);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
            color: white;
        }
        
        .whatsapp-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        
        .footer-note {
            text-align: center;
            color: #666;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .countdown-timer {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
            font-weight: 600;
            color: #856404;
        }
        
        .timer-value {
            font-size: 1.5rem;
            color: #e63946;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="container payment-container">
        <!-- Header Section -->
        <div class="header-section text-center">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="badge badge-booking">
                    <i class="fas fa-receipt me-2"></i>Kode Booking
                </span>
                <span class="badge badge-booking">
                    <i class="fas fa-calendar-check me-2"></i>{{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}
                </span>
            </div>
            
            <h1 class="display-5 fw-bold mb-3">
               </i>Pembayaran Booking
            </h1>
            <p class="lead mb-0">Lakukan pembayaran sebelum waktu yang ditentukan untuk mengkonfirmasi booking Anda</p>
        </div>
        
        <!-- Countdown Timer (opsional) -->
        <div class="countdown-timer">
            <i class="fas fa-clock me-2"></i> Selesaikan pembayaran dalam: 
            <span class="timer-value" id="countdown">23:59:59</span>
        </div>
        
        <!-- Informasi Booking -->
        <div class="info-card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Detail Booking
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Kode Booking</span>
                            <span class="info-value">{{ $booking->booking_code }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama Pemesan</span>
                            <span class="info-value">{{ $booking->customer_name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">No. Telepon</span>
                            <span class="info-value">{{ $booking->customer_phone }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Lapangan</span>
                            <span class="info-value">{{ $booking->court->court_name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tanggal</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Waktu</span>
                            <span class="info-value">{{ $booking->start_time }} - {{ $booking->end_time }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="info-row mt-3 pt-3" style="border-top: 2px dashed #ddd;">
                    <span class="info-label" style="font-size: 1.2rem;">Total Pembayaran</span>
                    <span class="total-price">Rp {{ number_format($booking->total_price) }}</span>
                </div>
            </div>
        </div>
        
        <!-- Metode Pembayaran -->
        <div class="info-card payment-method-card">
            <div class="card-header">
                <i class="fas fa-wallet me-2"></i>Metode Pembayaran
            </div>
            <div class="card-body">
                <h5 class="mb-4"><i class="fas fa-university me-2"></i>Transfer Bank</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="bank-option">
                            <div class="bank-icon">
                                <i class="fab fa-bank"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Bank BCA</h6>
                                <p class="mb-1"><small>No. Rekening:</small></p>
                                <h5 class="mb-1">1234 5678 9012</h5>
                                <p class="mb-0 text-muted"><small>A/N: GOR Badminton</small></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="bank-option">
                            <div class="bank-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Bank Mandiri</h6>
                                <p class="mb-1"><small>No. Rekening:</small></p>
                                <h5 class="mb-1">9876 5432 1098</h5>
                                <p class="mb-0 text-muted"><small>A/N: GOR Badminton</small></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="qris-section">
                    <h4><i class="fas fa-qrcode me-2"></i>Pembayaran via QRIS</h4>
                    <p class="mb-3">Scan QR Code di lokasi GOR untuk pembayaran cepat dan aman</p>
                    <div class="d-flex justify-content-center">
                        <div style="width: 150px; height: 150px; background-color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <!-- QR Code Placeholder -->
                            <div style="text-align: center;">
                                <i class="fas fa-qrcode" style="font-size: 4rem; color: #333;"></i>
                                <p class="mt-2 mb-0"><small>QR Code</small></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Pastikan Anda membayar sesuai dengan total yang tertera di atas. Booking akan otomatis dibatalkan jika pembayaran tidak diterima dalam waktu 24 jam.
                </div>
            </div>
        </div>
        
        <!-- Langkah-langkah Pembayaran -->
        <div class="steps-section">
            <h4 class="mb-4"><i class="fas fa-list-ol me-2"></i>Langkah-langkah Pembayaran</h4>
            
            <div class="step-item">
                <div class="step-number">1</div>
                <div>
                    <h6>Lakukan Pembayaran</h6>
                    <p class="mb-0">Transfer sesuai total ke salah satu rekening di atas atau scan QRIS. Simpan bukti pembayaran (screenshot/foto).</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-number">2</div>
                <div>
                    <h6>Konfirmasi ke Admin</h6>
                    <p class="mb-0">Klik tombol WhatsApp di bawah ini untuk mengirim bukti pembayaran ke admin kami.</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-number">3</div>
                <div>
                    <h6>Tunggu Konfirmasi</h6>
                    <p class="mb-0">Admin akan memverifikasi pembayaran Anda. Status booking akan berubah menjadi "Terkonfirmasi" setelah pembayaran diverifikasi.</p>
                </div>
            </div>
            
            <div class="step-item">
                <div class="step-number">4</div>
                <div>
                    <h6>Datang ke Lokasi</h6>
                    <p class="mb-0">Tunjukkan kode booking Anda saat datang ke GOR. Booking yang sudah dibayar dapat langsung digunakan sesuai jadwal.</p>
                </div>
            </div>
            
            <!-- Tombol WhatsApp -->
            <div class="text-center mt-5">
                @php
                $message = urlencode(
                    "Halo Admin GOR Badminton, saya sudah melakukan pembayaran booking.\n\n" .
                    "Kode Booking: {$booking->booking_code}\n" .
                    "Nama: {$booking->customer_name}\n" .
                    "Lapangan: {$booking->court->court_name}\n" .
                    "Tanggal: {$booking->booking_date}\n" .
                    "Waktu: {$booking->start_time} - {$booking->end_time}\n" .
                    "Total: Rp " . number_format($booking->total_price) . "\n\n" .
                    "Berikut saya lampirkan bukti pembayaran."
                );
                @endphp
                
                <a href="https://wa.me/{{ $adminPhone }}?text={{ $message }}" 
                   target="_blank" 
                   class="whatsapp-btn btn-lg">
                    <i class="fab fa-whatsapp whatsapp-icon"></i> Kirim Bukti Pembayaran via WhatsApp
                </a>
                
                <p class="mt-3 text-muted">
                    <small><i class="fas fa-info-circle me-1"></i> Pastikan Anda telah menyimpan bukti pembayaran sebelum mengklik tombol di atas</small>
                </p>
            </div>
        </div>
        
        <!-- Catatan Footer -->
        <div class="footer-note">
            <p class="mb-2">
                <i class="fas fa-phone-alt me-1"></i> Hubungi kami: (021) 1234-5678 | 
                <i class="fas fa-envelope me-1 ms-3"></i> info@gorbadminton.com
            </p>
            <p class="mb-0"><small>&copy; {{ date('Y') }} GOR Badminton. Semua hak dilindungi.</small></p>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Countdown Timer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set countdown timer 24 jam dari waktu booking dibuat
            const bookingTime = new Date("{{ $booking->created_at }}").getTime();
            const deadline = bookingTime + (24 * 60 * 60 * 1000); // 24 jam
            
            function updateCountdown() {
                const now = new Date().getTime();
                const timeLeft = deadline - now;
                
                if (timeLeft <= 0) {
                    document.getElementById('countdown').textContent = "00:00:00";
                    clearInterval(countdownInterval);
                    return;
                }
                
                const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
                
                document.getElementById('countdown').textContent = 
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
            
            // Update countdown setiap detik
            const countdownInterval = setInterval(updateCountdown, 1000);
            updateCountdown(); // Panggil sekali saat load
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan Badminton</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 40px;
            font-family: "Outfit", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;
        }
        
        .booking-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #2a9d8f 0%, #1d6f64 100%);
            color: white;
            padding: 25px 20px;
            border-bottom: none;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #2a9d8f;
            box-shadow: 0 0 0 0.25rem rgba(42, 157, 143, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(to right, #2a9d8f, #1d6f64);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #248277, #155c53);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3);
        }
        
        .badminton-icon {
            color: #2a9d8f;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .court-option {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .court-option:last-child {
            border-bottom: none;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .form-control, .form-select {
            border-left: none;
        }
        
        .error-container {
            border-radius: 10px;
            padding: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card booking-card">
                    <div class="card-header text-center">
                        <h2 class="mb-0">Booking Lapangan Badminton</h2>
                        <p class="mb-0 mt-2">Isi formulir di bawah untuk melakukan pemesanan</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="/booking" id="bookingForm">
                            @csrf
                            
                            <!-- Informasi Pemesan -->
                            <div class="mb-4">
                                <h5 class="mb-3" style="color: #2a9d8f;">
                                    <i class="fas fa-user-circle me-2"></i>Informasi Pemesan
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="customer_name" class="form-label">Nama Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Masukkan nama lengkap" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="customer_phone" class="form-label">Nomor Telepon</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" placeholder="Contoh: 081234567890" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pilihan Lapangan -->
                            <div class="mb-4">
                                <h5 class="mb-3" style="color: #2a9d8f;">
                                    <i class="fas fa-map-marker-alt me-2"></i>Pilih Lapangan
                                </h5>
                                
                                <label for="court_id" class="form-label">Lapangan Tersedia</label>
                                <select class="form-select form-select-lg mb-3" id="court_id" name="court_id" required>
                                    <option selected disabled value="">-- Pilih lapangan --</option>
                                    @foreach($courts as $court)
                                        <option value="{{ $court->id }}" class="court-option">
                                            {{ $court->court_name }} - Rp {{ number_format($court->price_per_hour) }}/jam
                                        </option>
                                    @endforeach
                                </select>
                                
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <small>Harga yang tertera adalah per jam. Durasi booking dapat dipilih di bawah.</small>
                                </div>
                            </div>
                            
                            <!-- Waktu Booking -->
                            <div class="mb-4">
                                <h5 class="mb-3" style="color: #2a9d8f;">
                                    <i class="fas fa-calendar-alt me-2"></i>Waktu Booking
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="booking_date" class="form-label">Tanggal Booking</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                            <input type="date" class="form-control" id="booking_date" name="booking_date" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="start_time" class="form-label">Waktu Mulai</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="duration" class="form-label">Durasi Booking</label>
                                        <select class="form-select" id="duration" name="duration">
                                            <option value="1">1 Jam</option>
                                            <option value="2">2 Jam</option>
                                            <option value="3" selected>3 Jam</option>
                                            <option value="4">4 Jam</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Perkiraan Selesai</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-hourglass-end"></i></span>
                                            <input type="text" class="form-control" id="end_time" value="-" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tombol Submit -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-check-circle me-2"></i>Booking Sekarang
                                </button>
                            </div>
                        </form>
                        
                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger error-container mt-4">
                                <h5 class="alert-heading">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan
                                </h5>
                                <p class="mb-0">{{ $errors->first() }}</p>
                            </div>
                        @endif
                        
                        <!-- Success Message (jika ada session success) -->
                        @if (session('success'))
                            <div class="alert alert-success error-container mt-4">
                                <h5 class="alert-heading">
                                    <i class="fas fa-check-circle me-2"></i>Berhasil!
                                </h5>
                                <p class="mb-0">{{ session('success') }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer text-center text-muted py-3">
                        <small>
                            <i class="fas fa-shield-alt me-1"></i> 
                            Data Anda akan diproses dengan aman. Konfirmasi booking akan dikirim via WhatsApp.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle dengan Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript untuk menghitung waktu selesai -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startTimeInput = document.getElementById('start_time');
            const durationSelect = document.getElementById('duration');
            const endTimeInput = document.getElementById('end_time');
            
            // Set tanggal minimum ke hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('booking_date').setAttribute('min', today);
            
            // Set waktu default
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            startTimeInput.value = `${hours}:${minutes}`;
            
            // Fungsi untuk menghitung waktu selesai
            function calculateEndTime() {
                const startTime = startTimeInput.value;
                const duration = parseInt(durationSelect.value);
                
                if (startTime) {
                    const [hours, minutes] = startTime.split(':').map(Number);
                    const startDate = new Date();
                    startDate.setHours(hours, minutes, 0, 0);
                    
                    // Tambah durasi
                    const endDate = new Date(startDate.getTime() + (duration * 60 * 60 * 1000));
                    
                    // Format waktu selesai
                    const endHours = endDate.getHours().toString().padStart(2, '0');
                    const endMinutes = endDate.getMinutes().toString().padStart(2, '0');
                    
                    endTimeInput.value = `${endHours}:${endMinutes}`;
                }
            }
            
            // Panggil fungsi saat waktu mulai atau durasi berubah
            startTimeInput.addEventListener('change', calculateEndTime);
            durationSelect.addEventListener('change', calculateEndTime);
            
            // Hitung waktu selesai saat pertama kali load
            calculateEndTime();
        });
    </script>
</body>
</html>
<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperationalTime;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Tampilkan form booking (user tanpa login)
     */
    public function create()
    {
        return view('booking.create', [
            'courts' => Court::where('status', 'aktif')->get(),
        ]);
    }

    /**
     * Simpan booking & redirect ke halaman pembayaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:100',
            'customer_phone'  => 'required|string|max:20',
            'court_id'        => 'required|exists:courts,id',
            'booking_date'    => 'required|date',
            'start_time'      => 'required',
            'duration'        => 'required|integer|min:1|max:4',
        ]);

        /* =====================================================
         | 1. CEK JAM OPERASIONAL
         ===================================================== */
        $dayEn = strtolower(date('l', strtotime($request->booking_date)));

        $dayMap = [
            'monday'    => 'senin',
            'tuesday'   => 'selasa',
            'wednesday' => 'rabu',
            'thursday'  => 'kamis',
            'friday'    => 'jumat',
            'saturday'  => 'sabtu',
            'sunday'    => 'minggu',
        ];

        $operational = OperationalTime::where('day', $dayMap[$dayEn] ?? null)
            ->where('is_active', true)
            ->first();

        if (!$operational) {
            return back()->withErrors('GOR tutup pada hari tersebut.');
        }

        $endTime = date(
            'H:i',
            strtotime($request->start_time . " +{$request->duration} hours")
        );

        if (
            $request->start_time < $operational->open_time ||
            $endTime > $operational->close_time
        ) {
            return back()->withErrors('Waktu booking di luar jam operasional.');
        }

        /* =====================================================
         | 2. CEK BENTROK BOOKING
         ===================================================== */
        $conflict = Booking::where('court_id', $request->court_id)
            ->where('booking_date', $request->booking_date)
            ->where(function ($q) use ($request, $endTime) {
                $q->where('start_time', '<', $endTime)
                  ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors('Waktu tersebut sudah dibooking.');
        }

        /* =====================================================
         | 3. HITUNG TOTAL HARGA
         ===================================================== */
        $court = Court::findOrFail($request->court_id);
        $totalPrice = $court->price_per_hour * $request->duration;

        /* =====================================================
         | 4. SIMPAN BOOKING
         ===================================================== */
        $booking = Booking::create([
            'booking_code'   => 'GOR-' . strtoupper(Str::random(6)),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'court_id'       => $court->id,
            'booking_date'   => $request->booking_date,
            'start_time'     => $request->start_time,
            'end_time'       => $endTime,
            'duration'       => $request->duration,
            'total_price'    => $totalPrice,
            'payment_status' => 'pending',
        ]);

        /* =====================================================
         | 5. REDIRECT KE HALAMAN PEMBAYARAN
         ===================================================== */
        return redirect()->route('booking.payment', $booking->booking_code);
    }

    /**
     * Halaman pembayaran (static)
     */
    public function payment($code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        return view('booking.payment', [
            'booking'    => $booking,
            // GANTI dengan nomor admin / kasir
            'adminPhone' => '6281234567890',
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'customer_name',
        'customer_phone',
        'court_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration',
        'total_price',
        'payment_status',
    ];

    /* ================= RELATIONSHIP ================= */

    // Booking milik satu lapangan
    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    // Booking punya satu pembayaran
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'payment_method',
        'amount',
        'payment_status',
        'paid_at',
        'handled_by',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    /* ================= RELATIONSHIP ================= */

    // Payment milik satu booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Payment ditangani oleh admin/kasir
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

}

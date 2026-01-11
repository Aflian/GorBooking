<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = [
        'court_name',
        'court_type',
        'price_per_hour',
        'status',
    ];

    /* ================= RELATIONSHIP ================= */

    // 1 lapangan punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

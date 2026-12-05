<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'flight_id',
        'booking_reference',
        'passengers',
        'total_price',
        'booking_status',
        'payment_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }
    public function bookingPassengers()
    {
        return $this->hasMany(BookingPassenger::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

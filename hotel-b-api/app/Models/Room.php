<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'hotel_id',
        'room_name',
        'room_type',
        'capacity',
        'price',
        'total_rooms',
        'description',
    ];

    // Kamar dimiliki oleh satu hotel
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    // Satu kamar dapat memiliki banyak booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

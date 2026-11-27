<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'room_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'check_in',
        'check_out',
        'quantity',
        'total_price',
        'booking_code',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}

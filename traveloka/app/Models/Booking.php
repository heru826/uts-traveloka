<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'hotel_source',
        'hotel_booking_id',
        'hotel_booking_code',
        'hotel_id',
        'room_id',
        'hotel_name',
        'room_name',
        'customer_name',
        'customer_email',
        'customer_phone',
        'check_in',
        'check_out',
        'quantity',
        'total_price',
        'status',
        'hotel_response',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
        'hotel_response' => 'array',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    // Kolom yang boleh diisi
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

    // Mengubah tanggal dan harga ke tipe data yang sesuai
    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
    ];

    // Booking dimiliki oleh satu kamar
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'address',
        'city',
        'description',
        'phone',
    ];

    // Satu hotel memiliki banyak kamar
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}

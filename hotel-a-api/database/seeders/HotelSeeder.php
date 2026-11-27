<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\Room;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $hotel = Hotel::create([
            'name' => 'Hotel A',
            'address' => 'Jl. Raya Situbondo No. 10',
            'city' => 'Situbondo',
            'description' => 'Hotel nyaman dengan fasilitas lengkap.',
            'phone' => '081234567890',
        ]);

        Room::create([
            'hotel_id' => $hotel->id,
            'room_name' => 'Kamar Standard 101',
            'room_type' => 'Standard',
            'capacity' => 2,
            'price' => 250000,
            'total_rooms' => 5,
            'description' => 'Kamar standard untuk dua orang.',
        ]);

        Room::create([
            'hotel_id' => $hotel->id,
            'room_name' => 'Kamar Deluxe 201',
            'room_type' => 'Deluxe',
            'capacity' => 2,
            'price' => 400000,
            'total_rooms' => 3,
            'description' => 'Kamar deluxe dengan fasilitas tambahan.',
        ]);
    }
}

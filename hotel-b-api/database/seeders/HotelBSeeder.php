<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelBSeeder extends Seeder
{
    public function run(): void
    {
        // Cari Hotel B yang sudah tersimpan
        $hotel = DB::table('hotels')
            ->where('name', 'Hotel B')
            ->first();

        // Buat Hotel B jika belum tersedia
        if (!$hotel) {
            $hotelId = DB::table('hotels')->insertGetId([
                'name' => 'Hotel B',
                'address' => 'Jl. Raya Bondowoso No. 25',
                'city' => 'Bondowoso',
                'description' => 'Hotel nyaman dengan fasilitas lengkap.',
                'phone' => '081298765432',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $hotelId = $hotel->id;
        }

        // Data kamar Hotel B
        $rooms = [
            [
                'room_name' => 'Standard 101',
                'room_type' => 'Standard',
                'capacity' => 2,
                'price' => 300000,
                'total_rooms' => 5,
                'description' => 'Kamar standard untuk dua orang.',
            ],
            [
                'room_name' => 'Suite 201',
                'room_type' => 'Suite',
                'capacity' => 4,
                'price' => 550000,
                'total_rooms' => 2,
                'description' => 'Kamar suite untuk empat orang.',
            ],
        ];

        // Simpan kamar tanpa membuat duplikat
        foreach ($rooms as $room) {
            DB::table('rooms')->updateOrInsert(
                [
                    'hotel_id' => $hotelId,
                    'room_name' => $room['room_name'],
                ],
                array_merge($room, [
                    'hotel_id' => $hotelId,
                    'updated_at' => now(),
                ])
            );
        }
    }
}
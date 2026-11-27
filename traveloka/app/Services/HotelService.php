<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HotelService
{
    // Mengambil data hotel dari Hotel A dan Hotel B
    public function getHotels(): array
    {
        $hotels = [];

        $sources = [
            'Hotel A' => config('services.hotel_a.url'),
            'Hotel B' => config('services.hotel_b.url'),
        ];

        foreach ($sources as $name => $url) {
            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get($url . '/hotel');

                if ($response->successful()) {
                    $data = $response->json('data', []);

                    foreach ($data as $hotel) {
                        $hotel['source'] = $name;
                        $hotels[] = $hotel;
                    }
                }
            } catch (\Throwable $e) {
                // Jika salah satu API mati, API lainnya tetap bisa digunakan.
                continue;
            }
        }

        return $hotels;
    }

    // Mengambil data kamar dari Hotel A dan Hotel B
    public function getRooms(): array
    {
        $rooms = [];

        $sources = [
            'Hotel A' => config('services.hotel_a.url'),
            'Hotel B' => config('services.hotel_b.url'),
        ];

        foreach ($sources as $name => $url) {
            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get($url . '/rooms');

                if ($response->successful()) {
                    $data = $response->json('data', []);

                    foreach ($data as $room) {
                        $room['source'] = $name;
                        $rooms[] = $room;
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $rooms;
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\HotelService;

class HotelController extends Controller
{
    protected $hotelService;

    public function __construct(HotelService $hotelService)
    {
        $this->hotelService = $hotelService;
    }

    // Menampilkan daftar hotel dari Hotel A dan Hotel B
    public function index()
    {
        $hotels = $this->hotelService->getHotels();

        return view('hotels.index', compact('hotels'));
    }

    // Menampilkan daftar kamar dari Hotel A dan Hotel B
    public function rooms()
    {
        $rooms = $this->hotelService->getRooms();

        return view('hotels.rooms', compact('rooms'));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    // Menampilkan informasi hotel
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Hotel::with('rooms')->get()
        ]);
    }

    // Menampilkan detail hotel
    public function show($id)
    {
        $hotel = Hotel::with('rooms')->find($id);

        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $hotel
        ]);
    }
}

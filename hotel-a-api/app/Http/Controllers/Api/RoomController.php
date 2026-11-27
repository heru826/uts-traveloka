<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;

class RoomController extends Controller
{
    // Menampilkan semua kamar
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Room::with('hotel')->get()
        ]);
    }

    // Menampilkan detail kamar
    public function show($id)
    {
        $room = Room::with('hotel')->find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $room
        ]);
    }
}

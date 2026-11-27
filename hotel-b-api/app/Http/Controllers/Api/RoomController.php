<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomController extends Controller
{
    // Menampilkan semua kamar beserta informasi hotel
    public function index(): JsonResponse
    {
        $rooms = Room::with('hotel')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil diambil.',
            'data' => $rooms,
        ], 200);
    }

    // Menampilkan detail kamar berdasarkan ID
    public function show(int $id): JsonResponse
    {
        $room = Room::with('hotel')->find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kamar berhasil diambil.',
            'data' => $room,
        ], 200);
    }
}

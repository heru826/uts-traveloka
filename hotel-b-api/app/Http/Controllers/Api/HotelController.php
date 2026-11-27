<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelController extends Controller
{
    // Menampilkan semua data hotel beserta kamar
    public function index(): JsonResponse
    {
        $hotels = Hotel::with('rooms')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data hotel berhasil diambil.',
            'data' => $hotels,
        ], 200);
    }

    // Menampilkan detail hotel berdasarkan ID
    public function show(int $id): JsonResponse
    {
        $hotel = Hotel::with('rooms')->find($id);

        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail hotel berhasil diambil.',
            'data' => $hotel,
        ], 200);
    }
}

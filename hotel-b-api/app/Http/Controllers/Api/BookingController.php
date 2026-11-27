<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Menampilkan semua data pemesanan
    public function index(): JsonResponse
    {
        $bookings = Booking::with('room.hotel')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data pemesanan berhasil diambil.',
            'data' => $bookings,
        ], 200);
    }

    // Menampilkan detail pemesanan
    public function show(int $id): JsonResponse
    {
        $booking = Booking::with('room.hotel')->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pemesanan berhasil diambil.',
            'data' => $booking,
        ], 200);
    }

    // Membuat pemesanan kamar baru
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'quantity' => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Periksa jumlah kamar yang tersedia
        if ($validated['quantity'] > $room->total_rooms) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah kamar yang diminta melebihi ketersediaan.',
            ], 422);
        }

        // Hitung lama menginap
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);

        // Hitung total harga
        $totalPrice = $room->price * $validated['quantity'] * $nights;

        // Simpan pemesanan
        $booking = Booking::create([
            'room_id' => $room->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'booking_code' => 'HB-' . strtoupper(Str::random(8)),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pemesanan kamar berhasil dibuat.',
            'data' => $booking->load('room.hotel'),
        ], 201);
    }

    // Mengubah status pemesanan
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan tidak ditemukan.',
            ], 404);
        }

        $booking->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pemesanan berhasil diperbarui.',
            'data' => $booking->load('room.hotel'),
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Membuat pemesanan kamar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'quantity' => 'required|integer|min:1',
        ]);

        $booking = DB::transaction(function () use ($validated) {

            $room = Room::where('id', $validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $nights = now()->parse($validated['check_in'])
                ->diffInDays(now()->parse($validated['check_out']));

            $booked = Booking::where('room_id', $room->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('check_in', '<', $validated['check_out'])
                ->where('check_out', '>', $validated['check_in'])
                ->sum('quantity');

            if ($booked + $validated['quantity'] > $room->total_rooms) {
                abort(422, 'Kamar tidak tersedia pada tanggal tersebut');
            }

            return Booking::create([
                ...$validated,
                'total_price' => $room->price * $nights
                    * $validated['quantity'],
                'booking_code' => 'HTLA-' . strtoupper(Str::random(8)),
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ], 201);
    }

    // Menampilkan daftar booking
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Booking::with('room')->latest()->get()
        ]);
    }

    // Menampilkan detail booking
    public function show($id)
    {
        $booking = Booking::with('room.hotel')->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }

    // Mengubah status pemesanan
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        $booking->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status booking berhasil diperbarui.',
            'data' => $booking->load('room.hotel'),
        ], 200);
    }
}

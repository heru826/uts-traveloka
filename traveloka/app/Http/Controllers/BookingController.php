<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'hotel_source' => 'required|in:hotel_a,hotel_b',
            'room_id' => 'required|integer|min:1',
        ]);

        $hotelUrl = config(
            'services.' . $validated['hotel_source'] . '.url'
        );

        if (!$hotelUrl) {
            abort(503, 'Konfigurasi API hotel belum tersedia.');
        }

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->get($hotelUrl . '/rooms/' . $validated['room_id']);

            if (!$response->successful() || !$response->json('data')) {
                abort(404, 'Kamar tidak ditemukan.');
            }

            $room = $response->json('data');

            if (!isset($room['hotel'])) {
                abort(422, 'Informasi hotel tidak lengkap.');
            }

            return view('bookings.create', [
                'room' => $room,
                'hotelSource' => $validated['hotel_source'],
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            abort(503, 'Server hotel tidak dapat dihubungi.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_source' => 'required|in:hotel_a,hotel_b',
            'room_id' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'quantity' => 'required|integer|min:1',
        ]);

        $hotelUrl = config(
            'services.' . $validated['hotel_source'] . '.url'
        );

        if (!$hotelUrl) {
            return back()->withInput()->withErrors([
                'hotel_source' => 'Konfigurasi API hotel belum tersedia.',
            ]);
        }

        try {
            // Mengambil informasi kamar
            $roomResponse = Http::acceptJson()
                ->timeout(15)
                ->get($hotelUrl . '/rooms/' . $validated['room_id']);

            if (!$roomResponse->successful()) {
                return back()->withInput()->withErrors([
                    'room_id' => 'Data kamar tidak ditemukan.',
                ]);
            }

            $room = $roomResponse->json('data');

            if (!$room || !isset($room['hotel'])) {
                return back()->withInput()->withErrors([
                    'room_id' => 'Informasi kamar tidak lengkap.',
                ]);
            }

            // Mengirim pemesanan ke hotel
            $bookingResponse = Http::acceptJson()
                ->timeout(20)
                ->post($hotelUrl . '/bookings', [
                    'room_id' => $validated['room_id'],
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'check_in' => $validated['check_in'],
                    'check_out' => $validated['check_out'],
                    'quantity' => $validated['quantity'],
                ]);

            $hotelData = $bookingResponse->json('data');

            if (
                !$bookingResponse->successful() ||
                !$bookingResponse->json('success') ||
                !$hotelData ||
                !isset($hotelData['total_price'])
            ) {
                return back()->withInput()->withErrors([
                    'booking' => $bookingResponse->json('message')
                        ?? 'Hotel gagal memproses pemesanan.',
                ]);
            }

            // Menyimpan transaksi ke database Traveloka
            $booking = DB::transaction(function () use (
                $validated,
                $room,
                $hotelData,
                $bookingResponse
            ) {
                return Booking::create([
                    'booking_code' => 'TRV-' . strtoupper(Str::random(8)),
                    'hotel_source' => $validated['hotel_source'],
                    'hotel_booking_id' => $hotelData['id'] ?? null,
                    'hotel_booking_code' => $hotelData['booking_code'] ?? null,
                    'hotel_id' => $room['hotel']['id'],
                    'room_id' => $room['id'],
                    'hotel_name' => $room['hotel']['name'],
                    'room_name' => $room['room_name'],
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'check_in' => $validated['check_in'],
                    'check_out' => $validated['check_out'],
                    'quantity' => $validated['quantity'],
                    'total_price' => $hotelData['total_price'],
                    'status' => $hotelData['status'] ?? 'pending',
                    'hotel_response' => $bookingResponse->json(),
                ]);
            });

            // Mengarahkan ke halaman konfirmasi
            return redirect()->route('bookings.success', $booking->id);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return back()->withInput()->withErrors([
                'booking' => 'Tidak dapat terhubung ke server hotel.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'booking' => 'Terjadi kesalahan saat memproses pemesanan.',
            ]);
        }
    }

    // Halaman konfirmasi pemesanan
    public function success($id)
    {
        $booking = Booking::findOrFail($id);

        return view('bookings.success', compact('booking'));
    }


    public function index(Request $request)
    {
        // Sinkronisasi status sebelum menampilkan riwayat
        $this->syncBookingStatuses();

        $query = Booking::query();

        // Pencarian kode booking, hotel, dan pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('hotel_name', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pagination
        $bookings = $query->latest()
            ->paginate(8)
            ->withQueryString();

        // Ringkasan booking setelah sinkronisasi
        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        return view('bookings.index', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings'
        ));
    }


    /**
     * Sinkronisasi status booking dari server hotel.
     */
    private function syncBookingStatuses()
    {
        // Mengambil seluruh booking Traveloka
        $bookings = Booking::all();

        foreach ($bookings as $booking) {

            // Menentukan URL API berdasarkan hotel
            $hotelUrl = config(
                'services.' . $booking->hotel_source . '.url'
            );

            // Lewati jika konfigurasi atau ID booking tidak tersedia
            if (!$hotelUrl || !$booking->hotel_booking_id) {
                continue;
            }

            try {
                // Meminta detail booking dari server hotel
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get(
                        rtrim($hotelUrl, '/') .
                            '/bookings/' .
                            $booking->hotel_booking_id
                    );

                if (!$response->successful()) {
                    continue;
                }

                // Mengambil status terbaru dari API hotel
                $status = $response->json('data.status');

                // Memastikan status sesuai dengan pilihan yang tersedia
                if (!in_array($status, [
                    'pending',
                    'confirmed',
                    'cancelled'
                ])) {
                    continue;
                }

                // Memperbarui status di database Traveloka
                if ($booking->status !== $status) {
                    $booking->update([
                        'status' => $status,
                    ]);
                }
            } catch (\Throwable $e) {
                // Jika server hotel tidak dapat dihubungi,
                // proses booking lainnya tetap dilanjutkan.
                report($e);
                continue;
            }
        }
    }


    // Halaman detail pemesanan dari riwayat
    public function detail($id)
    {
        $booking = Booking::findOrFail($id);

        // Sinkronisasi status terbaru dari hotel
        $this->syncBookingStatuses();

        // Ambil ulang data booking setelah sinkronisasi
        $booking->refresh();

        return view('bookings.detail', compact('booking'));
    }


    // Detail booking dalam JSON
    public function show($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking,
        ]);
    }
}

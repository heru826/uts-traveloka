
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;

// Halaman utama Traveloka
Route::get('/', function () {
    return view('home.index');
});

// Halaman daftar hotel
Route::get('/hotels', [HotelController::class, 'index'])
    ->name('hotels.index');

// Halaman daftar kamar
Route::get('/rooms', [HotelController::class, 'rooms'])
    ->name('rooms.index');

// Formulir pemesanan kamar
Route::get('/booking/create', [BookingController::class, 'create'])
    ->name('booking.create');

// Memproses pemesanan
Route::post('/bookings', [BookingController::class, 'store'])
    ->name('bookings.store');

// Halaman konfirmasi pemesanan
Route::get('/booking/success/{id}', [BookingController::class, 'success'])
    ->name('bookings.success');

// API daftar booking
Route::get('/bookings', [BookingController::class, 'index'])
    ->name('bookings.index');

// API detail booking
Route::get('/bookings/{id}', [BookingController::class, 'show'])
    ->name('bookings.show');

Route::get('/booking/detail/{id}', [
    BookingController::class,
    'detail'
])->name('bookings.detail');

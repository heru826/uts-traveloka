
@extends('layouts.app')

@section('content')
@php
    $status = strtolower($booking->status ?? 'pending');

    $statusStyle = match ($status) {
        'confirmed' => 'bg-green-100 text-green-700 border-green-200',
        'cancelled' => 'bg-red-100 text-red-700 border-red-200',
        default => 'bg-yellow-100 text-yellow-700 border-yellow-200',
    };

    $statusLabel = match ($status) {
        'confirmed' => 'CONFIRMED',
        'cancelled' => 'CANCELLED',
        default => 'PENDING',
    };
@endphp

<div class="min-h-screen bg-gray-50 py-10">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Tombol kembali --}}
        <a href="{{ route('bookings.index') }}"
           class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-gray-600 transition hover:text-blue-600">
            <span>&larr;</span>
            Kembali ke Riwayat Pemesanan
        </a>

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                Traveloka / Pemesanan
            </p>

            <h1 class="mt-2 text-3xl font-extrabold text-gray-900">
                Detail Pemesanan
            </h1>

            <p class="mt-2 text-gray-500">
                Informasi lengkap mengenai transaksi pemesanan hotel Anda.
            </p>
        </div>

        {{-- Kode booking dan status --}}
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm text-gray-500">Kode Booking Traveloka</p>

                    <h2 class="mt-2 text-2xl font-extrabold tracking-wide text-gray-900">
                        {{ $booking->booking_code }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Simpan kode ini sebagai referensi pemesanan Anda.
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-sm font-medium text-gray-500">
                        Status Pemesanan
                    </p>

                    <span class="inline-flex items-center rounded-full border px-5 py-2 text-sm font-extrabold {{ $statusStyle }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Informasi hotel --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">
                    Informasi Hotel
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Detail hotel dan kamar yang telah Anda pesan.
                </p>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Nama Hotel</p>
                    <p class="mt-1 text-base font-bold text-gray-900">
                        {{ $booking->hotel_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nama Kamar</p>
                    <p class="mt-1 text-base font-bold text-gray-900">
                        {{ $booking->room_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Sumber Hotel</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ strtoupper(str_replace('_', ' ', $booking->hotel_source)) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kode Booking Hotel</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $booking->hotel_booking_code ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Jadwal menginap --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">
                    Jadwal Menginap
                </h3>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Check-in</p>
                    <p class="mt-2 text-lg font-bold text-gray-900">
                        {{ $booking->check_in ? \Carbon\Carbon::parse($booking->check_in)->format('d F Y') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Check-out</p>
                    <p class="mt-2 text-lg font-bold text-gray-900">
                        {{ $booking->check_out ? \Carbon\Carbon::parse($booking->check_out)->format('d F Y') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jumlah Kamar</p>
                    <p class="mt-2 text-lg font-bold text-gray-900">
                        {{ $booking->quantity }} Kamar
                    </p>
                </div>
            </div>
        </div>

        {{-- Data pelanggan --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">
                    Informasi Pelanggan
                </h3>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Nama Pelanggan</p>
                    <p class="mt-1 font-bold text-gray-900">
                        {{ $booking->customer_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="mt-1 font-bold text-gray-900">
                        {{ $booking->customer_email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nomor Telepon</p>
                    <p class="mt-1 font-bold text-gray-900">
                        {{ $booking->customer_phone ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Rincian pembayaran --}}
        <div class="mb-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">
                    Rincian Pembayaran
                </h3>
            </div>

            <div class="flex items-center justify-between gap-4 p-6">
                <div>
                    <p class="text-sm text-gray-500">Total Pembayaran</p>
                    <p class="mt-1 text-sm text-gray-500">
                        Untuk {{ $booking->quantity }} kamar
                    </p>
                </div>

                <p class="text-2xl font-extrabold text-blue-600">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row">
            <a href="{{ route('bookings.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100">
                Kembali ke Riwayat
            </a>

            <a href="{{ route('rooms.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">
                Pesan Hotel Lagi
            </a>
        </div>

        <p class="mt-8 text-center text-xs text-gray-400">
            TRAVELOKA - Sistem Layanan Pemesanan Hotel
        </p>

    </div>
</div>
@endsection

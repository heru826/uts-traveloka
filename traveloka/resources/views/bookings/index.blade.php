
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-5">

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-sm font-semibold text-blue-600 mb-2">
                TRAVELOKA / PEMESANAN
            </p>

            <h1 class="text-3xl font-bold text-slate-900">
                Riwayat Pemesanan
            </h1>

            <p class="text-slate-500 mt-2">
                Lihat dan pantau semua pemesanan hotel Anda.
            </p>
        </div>

        {{-- Judul Daftar Pemesanan --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Daftar Pemesanan
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Total {{ $bookings->total() }} pemesanan tercatat
                    </p>
                </div>

                <a href="{{ route('rooms.index') }}"
                   class="inline-flex justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    + Pesan Kamar
                </a>
            </div>
        </div>

        {{-- Ringkasan Pemesanan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Pemesanan</p>
                        <h3 class="text-3xl font-bold text-slate-900 mt-2">
                            {{ $totalBookings }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Menunggu Konfirmasi</p>
                        <h3 class="text-3xl font-bold text-amber-600 mt-2">
                            {{ $pendingBookings }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Dikonfirmasi</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $confirmedBookings }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Pencarian dan Filter --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 shadow-sm">

            <form action="{{ route('bookings.index') }}"
                  method="GET"
                  class="grid grid-cols-1 md:grid-cols-12 gap-4">

                <div class="md:col-span-7">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Cari Pemesanan
                    </label>

                    <div class="relative">
                        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m20 20-4-4"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Kode booking, nama hotel, atau pelanggan..."
                            class="w-full rounded-xl border border-slate-300 pl-12 pr-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                        >
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status Pemesanan
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                        <option value="">Semua Status</option>

                        <option value="pending" @selected(request('status') === 'pending')>
                            Pending
                        </option>

                        <option value="confirmed" @selected(request('status') === 'confirmed')>
                            Confirmed
                        </option>

                        <option value="cancelled" @selected(request('status') === 'cancelled')>
                            Cancelled
                        </option>
                    </select>
                </div>

                <div class="md:col-span-2 flex items-end gap-2">
                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition"
                    >
                        Cari
                    </button>

                    <a
                        href="{{ route('bookings.index') }}"
                        class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
                        title="Reset filter"
                    >
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Daftar Booking --}}
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">
                Daftar Transaksi
            </h2>

            <p class="text-sm text-slate-500">
                Menampilkan {{ $bookings->count() }} dari {{ $bookings->total() }} data
            </p>
        </div>

        @forelse ($bookings as $booking)

            <div class="bg-white border border-slate-200 rounded-2xl p-6 mb-4 shadow-sm hover:shadow-md transition">

                {{-- Kode Booking dan Status --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">
                            Kode Booking Traveloka
                        </p>

                        <h3 class="text-lg font-bold text-blue-600 mt-1">
                            {{ $booking->booking_code }}
                        </h3>
                    </div>

                    @php
                        $status = strtolower($booking->status);
                    @endphp

                    <span class="inline-flex w-fit rounded-full px-4 py-2 text-xs font-bold
                        {{ $status === 'confirmed'
                            ? 'bg-green-100 text-green-700'
                            : ($status === 'cancelled'
                                ? 'bg-red-100 text-red-700'
                                : 'bg-amber-100 text-amber-700') }}">
                        {{ strtoupper($booking->status) }}
                    </span>

                </div>

                <hr class="my-5 border-slate-100">

                {{-- Detail Booking --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <p class="text-xs text-slate-400 mb-2">
                            Hotel
                        </p>

                        <p class="font-bold text-slate-800">
                            {{ $booking->hotel_name }}
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $booking->room_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">
                            Tanggal Menginap
                        </p>

                        <p class="font-semibold text-slate-800">
                            {{ $booking->check_in->format('d M Y') }}
                            -
                            {{ $booking->check_out->format('d M Y') }}
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $booking->quantity }} kamar
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">
                            Total Pembayaran
                        </p>

                        <p class="text-lg font-bold text-slate-900">
                            Rp{{ number_format((float) $booking->total_price, 0, ',', '.') }}
                        </p>
                    </div>

                </div>

                {{-- Tombol Detail --}}
                <div class="flex justify-end mt-6 pt-5 border-t border-slate-100">
                    <a href="{{ route('bookings.detail', $booking->id) }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-blue-600 px-5 py-2.5 text-sm font-semibold text-blue-600 hover:bg-blue-50 transition">
                        Lihat Detail
                        <span>→</span>
                    </a>
                </div>

            </div>

        @empty

            {{-- Data Kosong --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-sm">

                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-slate-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-slate-800">
                    Tidak Ada Pemesanan
                </h3>

                <p class="text-slate-500 mt-2">
                    Tidak ditemukan data pemesanan yang sesuai dengan pencarian Anda.
                </p>

                <a href="{{ route('bookings.index') }}"
                   class="inline-block mt-5 rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset Pencarian
                </a>

            </div>

        @endforelse

        {{-- Pagination --}}
        @if ($bookings->hasPages())
            <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-5">
                {{ $bookings->links() }}
            </div>
        @endif

    </div>
</div>
@endsection

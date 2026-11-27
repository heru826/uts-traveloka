
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - Traveloka</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
        }
    </style>
</head>

<body class="text-slate-800">

    <nav class="bg-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-extrabold text-blue-600">
                traveloka<span class="text-slate-800">.</span>
            </a>

            <a href="/rooms" class="text-sm font-semibold text-slate-600 hover:text-blue-600">
                Cari kamar
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-5 py-12">

        <!-- Header sukses -->
        <section class="text-center mb-9">
            <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-green-600" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <p class="text-sm font-bold text-green-600 tracking-wider uppercase mb-2">
                Booking berhasil dibuat
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                Terima kasih atas pemesananmu!
            </h1>

            <p class="text-slate-500 mt-3 max-w-xl mx-auto">
                Data pemesananmu telah berhasil dikirim dan tercatat pada sistem hotel.
            </p>
        </section>

        <!-- Kode booking -->
        <section class="bg-blue-600 rounded-2xl p-6 md:p-8 text-white shadow-lg mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <p class="text-blue-100 text-sm mb-2">Kode booking Traveloka</p>
                    <h2 class="text-2xl md:text-3xl font-extrabold tracking-wider">
                        {{ $booking->booking_code }}
                    </h2>
                    <p class="text-blue-100 text-xs mt-3">
                        Simpan kode ini untuk referensi pemesananmu.
                    </p>
                </div>

                <div class="bg-white/15 rounded-xl px-5 py-4">
                    <p class="text-blue-100 text-xs mb-1">Status pemesanan</p>
                    <p class="font-extrabold text-lg uppercase">
                        {{ $booking->status }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Detail booking -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <div class="p-6 md:p-8 border-b border-slate-100">
                <div class="flex items-center justify-between gap-3 mb-6">
                    <h2 class="text-xl font-extrabold">Detail pemesanan</h2>
                    <span class="text-xs font-bold px-3 py-2 rounded-full bg-amber-50 text-amber-700">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>

                <div class="bg-slate-50 rounded-xl p-5">
                    <p class="text-xs text-slate-500 mb-2">Hotel</p>
                    <h3 class="text-xl font-extrabold text-slate-900">
                        {{ $booking->hotel_name }}
                    </h3>
                    <p class="text-slate-600 mt-1">
                        {{ $booking->room_name }}
                    </p>

                    <div class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-blue-700 bg-blue-50 px-3 py-2 rounded-lg">
                        {{ $booking->hotel_source === 'hotel_a' ? 'Hotel A' : 'Hotel B' }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-7">
                    <div>
                        <p class="text-xs text-slate-400 mb-2">Check-in</p>
                        <p class="font-bold text-slate-900">
                            {{ $booking->check_in->format('d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Check-out</p>
                        <p class="font-bold text-slate-900">
                            {{ $booking->check_out->format('d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Jumlah kamar</p>
                        <p class="font-bold text-slate-900">
                            {{ $booking->quantity }} kamar
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Nama pelanggan</p>
                        <p class="font-bold text-slate-900">
                            {{ $booking->customer_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Email</p>
                        <p class="font-semibold text-slate-900 break-all">
                            {{ $booking->customer_email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-2">Nomor telepon</p>
                        <p class="font-semibold text-slate-900">
                            {{ $booking->customer_phone }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ringkasan harga -->
            <div class="p-6 md:p-8">
                <div class="flex justify-between items-center gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Total harga pemesanan</p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $booking->quantity }} kamar
                        </p>
                    </div>

                    <p class="text-2xl md:text-3xl font-extrabold text-blue-600">
                        Rp{{ number_format((float) $booking->total_price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="border-t border-slate-100 mt-6 pt-5">
                    <p class="text-xs text-slate-400">Kode booking dari hotel</p>
                    <p class="font-bold text-slate-800 mt-1">
                        {{ $booking->hotel_booking_code ?? 'Belum tersedia' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Informasi -->
        <section class="bg-amber-50 border border-amber-100 rounded-xl p-5 mt-6">
            <div class="flex gap-3">
                <div class="text-amber-600 text-xl">ⓘ</div>
                <div>
                    <h3 class="font-bold text-amber-900 text-sm">
                        Informasi status pemesanan
                    </h3>
                    <p class="text-sm text-amber-800 mt-1 leading-relaxed">
                        Status pemesanan saat ini adalah
                        <strong>{{ strtoupper($booking->status) }}</strong>.
                        Silakan hubungi pihak hotel untuk informasi lebih lanjut mengenai konfirmasi dan pembayaran.
                    </p>
                </div>
            </div>
        </section>

        <!-- Tombol -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8">
            <a href="/rooms"
                class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition">
                Pesan kamar lainnya
            </a>

            <a href="/"
                class="flex-1 text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold py-4 rounded-xl transition">
                Kembali ke beranda
            </a>
        </div>

    </main>

    <footer class="text-center text-xs text-slate-400 py-8">
        © {{ date('Y') }} Traveloka. All rights reserved.
    </footer>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kamar - Traveloka</title>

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

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-extrabold text-blue-600">
                traveloka<span class="text-slate-800">.</span>
            </a>

            <a href="/rooms" class="text-sm font-semibold text-slate-600 hover:text-blue-600">
                Kembali ke kamar
            </a>
        </div>
    </nav>


    <main class="max-w-6xl mx-auto px-6 py-10">

        <div class="mb-8">
            <p class="text-sm font-bold text-blue-600 mb-2">
                BOOKING KAMAR
            </p>

            <h1 class="text-3xl font-extrabold text-slate-900">
                Lengkapi pemesananmu
            </h1>

            <p class="text-slate-500 mt-2">
                Isi informasi pelanggan dan jadwal menginap.
            </p>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- FORM --}}
            <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8">

                <h2 class="text-xl font-bold mb-6">
                    Informasi pelanggan
                </h2>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                        <p class="font-bold mb-2">Periksa kembali data berikut:</p>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="hotel_source" value="{{ $hotelSource }}">
                    <input type="hidden" name="room_id" value="{{ $room['id'] }}">

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Nama lengkap
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                maxlength="100"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Email
                            </label>

                            <input
                                type="email"
                                name="customer_email"
                                value="{{ old('customer_email') }}"
                                placeholder="contoh@email.com"
                                required
                                maxlength="100"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Nomor telepon
                            </label>

                            <input
                                type="tel"
                                name="customer_phone"
                                value="{{ old('customer_phone') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                                maxlength="20"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Check-in
                                </label>

                                <input
                                    type="date"
                                    name="check_in"
                                    id="checkIn"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('check_in') }}"
                                    required
                                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Check-out
                                </label>

                                <input
                                    type="date"
                                    name="check_out"
                                    id="checkOut"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    value="{{ old('check_out') }}"
                                    required
                                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500"
                                >
                            </div>

                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Jumlah kamar
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="{{ $room['total_rooms'] }}"
                                value="{{ old('quantity', 1) }}"
                                required
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500"
                            >

                            <p class="text-xs text-slate-400 mt-2">
                                Maksimal {{ $room['total_rooms'] }} kamar berdasarkan jumlah kamar yang terdaftar.
                            </p>
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition">
                        Konfirmasi Pemesanan
                    </button>

                    <p class="text-xs text-slate-400 text-center mt-4">
                        Pemesanan akan dikirim ke sistem hotel untuk diperiksa ketersediaannya.
                    </p>

                </form>

            </section>


            {{-- DETAIL KAMAR --}}
            <aside class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 h-fit">

                <h2 class="font-bold text-lg mb-5">
                    Ringkasan kamar
                </h2>

                <div class="bg-blue-50 rounded-xl p-4 mb-5">
                    <p class="text-xs font-bold text-blue-700 uppercase">
                        {{ $hotelSource === 'hotel_a' ? 'Hotel A' : 'Hotel B' }}
                    </p>

                    <h3 class="font-extrabold text-lg mt-2">
                        {{ $room['room_name'] }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $room['room_type'] }}
                    </p>
                </div>

                <div class="space-y-4 text-sm">

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Nama hotel</span>
                        <span class="font-semibold text-right">
                            {{ $room['hotel']['name'] }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Lokasi</span>
                        <span class="font-semibold text-right">
                            {{ $room['hotel']['city'] }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kapasitas</span>
                        <span class="font-semibold">
                            {{ $room['capacity'] }} orang
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kamar tersedia</span>
                        <span class="font-semibold">
                            {{ $room['total_rooms'] }}
                        </span>
                    </div>

                </div>

                <div class="border-t border-slate-100 mt-6 pt-5">
                    <p class="text-xs text-slate-400 mb-2">
                        Harga per kamar / malam
                    </p>

                    <p class="text-2xl font-extrabold text-blue-600">
                        Rp{{ number_format((float) $room['price'], 0, ',', '.') }}
                    </p>
                </div>

            </aside>

        </div>

    </main>


    <footer class="text-center text-xs text-slate-400 py-8">
        © {{ date('Y') }} Traveloka. All rights reserved.
    </footer>


    <script>
        const checkIn = document.getElementById('checkIn');
        const checkOut = document.getElementById('checkOut');

        checkIn.addEventListener('change', function () {
            if (!this.value) return;

            const nextDay = new Date(this.value + 'T00:00:00');
            nextDay.setDate(nextDay.getDate() + 1);

            const minimum = [
                nextDay.getFullYear(),
                String(nextDay.getMonth() + 1).padStart(2, '0'),
                String(nextDay.getDate()).padStart(2, '0')
            ].join('-');

            checkOut.min = minimum;

            if (checkOut.value && checkOut.value < minimum) {
                checkOut.value = minimum;
            }
        });
    </script>

</body>
</html>

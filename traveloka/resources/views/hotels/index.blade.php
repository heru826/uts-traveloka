
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hotels | Traveloka</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-slate-50 text-slate-800" style="font-family: Inter, sans-serif">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

            <a href="/" class="text-3xl font-extrabold text-blue-700 tracking-tight">
                traveloka<span class="text-orange-500">.</span>
            </a>

            <div class="hidden md:flex items-center gap-9 text-sm font-semibold">
                <a href="/" class="text-slate-600 hover:text-blue-700">Beranda</a>
                <a href="/hotels" class="text-blue-700">Hotel</a>
                <a href="/#keunggulan" class="text-slate-600 hover:text-blue-700">Keunggulan</a>
                <a href="/#tentang" class="text-slate-600 hover:text-blue-700">Tentang Kami</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="#" class="hidden sm:block text-blue-700 font-bold text-sm">
                    Masuk
                </a>

                <a href="#" class="bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold text-sm hover:bg-blue-800 transition">
                    Daftar
                </a>
            </div>

        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="relative min-h-[420px] flex items-center overflow-hidden">

        <img
            src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=2000&q=85"
            alt="Luxury hotel"
            class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/60 to-slate-900/10"></div>

        <div class="relative max-w-7xl mx-auto px-6 w-full py-20">

            <span class="inline-block bg-white/15 border border-white/30 text-white text-sm px-4 py-2 rounded-full">
                ✨ Discover Your Perfect Stay
            </span>

            <h1 class="text-white text-4xl md:text-6xl font-extrabold leading-tight mt-6 max-w-3xl">
                Temukan Pengalaman
                <span class="text-orange-400">Menginap Terbaik.</span>
            </h1>

            <p class="text-slate-200 mt-5 text-base md:text-lg max-w-2xl leading-8">
                Jelajahi berbagai pilihan hotel, temukan akomodasi terbaik,
                dan nikmati perjalanan yang lebih nyaman bersama Traveloka.
            </p>

            <a href="#daftar-hotel"
               class="inline-flex mt-8 bg-orange-500 hover:bg-orange-600 text-white font-bold px-7 py-4 rounded-xl transition shadow-lg">
                Jelajahi Hotel →
            </a>

        </div>
    </section>


    <!-- MAIN CONTENT -->
    <main id="daftar-hotel" class="max-w-7xl mx-auto px-6 py-14">

        <!-- TITLE -->
        <div class="mb-8">
            <p class="text-blue-700 font-bold uppercase tracking-widest text-xs">
                Explore Our Hotels
            </p>

            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-3 mt-2">

                <div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                        Temukan Hotel Pilihan
                    </h2>

                    <p class="text-slate-500 mt-3">
                        Pilih akomodasi terbaik untuk perjalanan Anda.
                    </p>
                </div>

                <p class="text-sm text-slate-500">
                    <span class="font-bold text-slate-900">{{ count($hotels) }}</span>
                    hotel tersedia
                </p>

            </div>
        </div>


        <!-- SEARCH -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-10">

            <label for="hotelSearch" class="block text-xs font-bold text-slate-500 mb-3">
                CARI HOTEL
            </label>

            <div class="flex flex-col md:flex-row gap-3">

                <input
                    id="hotelSearch"
                    type="search"
                    placeholder="Masukkan nama hotel, alamat, atau kota..."
                    class="flex-1 outline-none border border-slate-200 rounded-xl px-5 py-4 focus:border-blue-600 focus:ring-2 focus:ring-blue-100">

                <button
                    type="button"
                    onclick="filterHotels()"
                    class="bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-xl px-8 py-4 transition">
                    🔍 Cari Hotel
                </button>

            </div>
        </div>


        <!-- HOTEL LIST -->
        @if(count($hotels) > 0)

            <div id="hotelList" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">

                @foreach($hotels as $hotel)

                    @php
                        $hotelName = $hotel['name'] ?? 'Nama Hotel';
                        $hotelCity = $hotel['city'] ?? '';
                        $hotelAddress = $hotel['address'] ?? '';
                        $hotelSource = $hotel['source'] ?? 'Hotel';

                        // Foto berbeda berdasarkan sumber hotel
                        $hotelImages = [
                            'Hotel A' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=85',
                            'Hotel B' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=85',
                        ];

                        $hotelImage = $hotelImages[$hotelSource]
                            ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=85';
                    @endphp

                    <article
                        class="hotel-card group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-2xl hover:-translate-y-1 transition duration-300"
                        data-search="{{ strtolower($hotelName . ' ' . $hotelCity . ' ' . $hotelAddress) }}">

                        <!-- HOTEL IMAGE -->
                        <div class="relative h-60 overflow-hidden">

                            <img
                                src="{{ $hotelImage }}"
                                alt="{{ $hotelName }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <span class="absolute top-4 left-4 bg-white text-blue-700 px-4 py-2 rounded-full text-xs font-bold shadow">
                                {{ $hotelSource }}
                            </span>

                            <div class="absolute bottom-0 inset-x-0 h-20 bg-gradient-to-t from-black/40 to-transparent"></div>

                        </div>


                        <!-- HOTEL INFORMATION -->
                        <div class="p-6">

                            <div class="flex items-center justify-between gap-3">

                                <span class="text-xs text-emerald-700 font-bold">
                                    ● Informasi Hotel
                                </span>

                                <span class="text-xs font-semibold text-slate-400">
                                    Accommodation
                                </span>

                            </div>

                            <h3 class="text-xl font-extrabold text-slate-900 mt-3">
                                {{ $hotelName }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-3 leading-6">
                                📍 {{ $hotelAddress ?: 'Alamat belum tersedia' }}
                            </p>

                            @if($hotelCity)
                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $hotelCity }}
                                </p>
                            @endif

                            <p class="text-sm text-slate-600 leading-6 mt-4 min-h-12">
                                {{ $hotel['description'] ?? 'Informasi dan fasilitas hotel tersedia untuk Anda.' }}
                            </p>

                            <!-- CARD FOOTER -->
                            <div class="border-t border-slate-100 mt-5 pt-5 flex items-center justify-between gap-3">

                                <div>
                                    <p class="text-xs text-slate-400">
                                        Penyedia Hotel
                                    </p>

                                    <p class="font-bold text-slate-800 text-sm mt-1">
                                        {{ $hotelSource }}
                                    </p>
                                </div>

                                <a href="{{ route('rooms.index') }}"
                                   class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl text-sm font-bold transition whitespace-nowrap">
                                    Lihat Kamar →
                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>


            <!-- EMPTY SEARCH -->
            <div id="emptySearch" class="hidden bg-white rounded-2xl border border-slate-200 p-12 text-center mt-8">

                <div class="text-5xl">🔍</div>

                <h3 class="text-xl font-bold mt-4">
                    Hotel Tidak Ditemukan
                </h3>

                <p class="text-slate-500 mt-2">
                    Coba gunakan nama hotel atau kota lainnya.
                </p>

            </div>

        @else

            <!-- EMPTY DATA -->
            <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">

                <div class="text-5xl">🏨</div>

                <h3 class="text-xl font-bold mt-5">
                    Belum Ada Hotel Tersedia
                </h3>

                <p class="text-slate-500 mt-2">
                    Pastikan API Hotel A dan Hotel B sedang berjalan.
                </p>

            </div>

        @endif

    </main>


    <!-- FOOTER -->
    <footer class="bg-slate-950 text-white mt-10">

        <div class="max-w-7xl mx-auto px-6 py-12">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div>
                    <h2 class="text-3xl font-extrabold">
                        traveloka<span class="text-orange-500">.</span>
                    </h2>

                    <p class="text-slate-400 text-sm leading-7 mt-4 max-w-sm">
                        Your trusted travel companion.
                        Temukan pengalaman perjalanan terbaik bersama kami.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Navigasi</h3>

                    <div class="flex flex-col gap-3 text-sm text-slate-400">
                        <a href="/" class="hover:text-white">Beranda</a>
                        <a href="/hotels" class="hover:text-white">Hotel</a>
                        <a href="/rooms" class="hover:text-white">Kamar</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Tentang Traveloka</h3>

                    <p class="text-slate-400 text-sm leading-7">
                        Satu platform untuk menemukan pilihan hotel
                        dan melakukan pemesanan dengan mudah.
                    </p>
                </div>

            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} Traveloka. All rights reserved.
            </div>

        </div>

    </footer>


    <!-- HOTEL SEARCH SCRIPT -->
    <script>
        const hotelSearch = document.getElementById('hotelSearch');

        function filterHotels() {
            const keyword = hotelSearch.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.hotel-card');

            let visible = 0;

            cards.forEach(card => {
                const data = card.dataset.search;
                const match = data.includes(keyword);

                card.style.display = match ? '' : 'none';

                if (match) {
                    visible++;
                }
            });

            const emptySearch = document.getElementById('emptySearch');

            if (emptySearch) {
                emptySearch.classList.toggle('hidden', visible > 0);
            }
        }

        if (hotelSearch) {
            hotelSearch.addEventListener('input', filterHotels);
        }
    </script>

</body>
</html>

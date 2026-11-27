
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - Traveloka</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
        }

        .room-card {
            transition: all .25s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 23, 42, .09);
        }
    </style>
</head>

<body class="text-slate-800">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <a href="/" class="text-2xl font-extrabold text-blue-600">
                traveloka<span class="text-slate-800">.</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="/" class="hover:text-blue-600">Beranda</a>
                <a href="/hotels" class="hover:text-blue-600">Hotel</a>
                <a href="/rooms" class="text-blue-600">Kamar</a>
            </div>

            <a href="/hotels"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold">
                Cari Hotel
            </a>

        </div>
    </nav>


    {{-- HERO --}}
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-6 pt-12 pb-10">

            <div class="max-w-2xl">
                <p class="text-blue-600 font-bold text-sm mb-3">
                    TEMUKAN KAMAR TERBAIK
                </p>

                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight text-slate-900">
                    Pilih kamar yang tepat untuk perjalananmu.
                </h1>

                <p class="text-slate-500 mt-5 leading-7">
                    Bandingkan pilihan kamar dari berbagai hotel dan
                    temukan kenyamanan terbaik dengan harga yang sesuai.
                </p>
            </div>

            {{-- SEARCH --}}
            <div class="mt-9 bg-white border border-slate-200 shadow-sm rounded-2xl p-3 flex flex-col md:flex-row gap-3">

                <div class="flex-1 flex items-center gap-3 px-4">
                    <span class="text-xl">⌕</span>

                    <input
                        type="text"
                        id="roomSearch"
                        placeholder="Cari nama kamar, hotel, atau kota..."
                        class="w-full py-3 outline-none text-sm"
                    >
                </div>

                <button
                    onclick="filterRooms()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold">
                    Cari Kamar
                </button>

            </div>

        </div>
    </section>


    {{-- ROOM LIST --}}
    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">

            <div>
                <p class="text-sm font-semibold text-blue-600 mb-2">
                    PILIHAN AKOMODASI
                </p>

                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                    Kamar tersedia
                </h2>

                <p class="text-slate-500 text-sm mt-2">
                    Temukan kamar sesuai kebutuhan perjalananmu.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                <span id="roomCount">{{ count($rooms) }}</span> pilihan kamar ditemukan
            </div>

        </div>


        <div id="roomList" class="grid grid-cols-1 md:grid-cols-2 gap-7">

            @forelse ($rooms as $room)

                @php
                    $roomName = $room['room_name'] ?? 'Nama Kamar';
                    $roomType = $room['room_type'] ?? 'Standard';
                    $capacity = $room['capacity'] ?? 0;
                    $price = (float) ($room['price'] ?? 0);
                    $hotelName = $room['hotel']['name'] ?? 'Hotel';
                    $hotelCity = $room['hotel']['city'] ?? '';
                    $hotelAddress = $room['hotel']['address'] ?? '';
                    $hotelSource = $room['source'] ?? $hotelName;
                    $description = $room['description'] ?? '';
                    $totalRooms = $room['total_rooms'] ?? 0;

                    // Foto berbeda untuk setiap tipe kamar dan hotel.
                    $roomImages = [
                        'Hotel A' => [
                            'Standard' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85',
                            'Deluxe' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1000&q=85',
                        ],
                        'Hotel B' => [
                            'Standard' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&q=85',
                            'Suite' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85',
                        ],
                    ];

                    $roomImage = $roomImages[$hotelSource][$roomType]
                        ?? 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=85';

                    $searchText = strtolower(
                        $roomName . ' ' .
                        $roomType . ' ' .
                        $hotelName . ' ' .
                        $hotelCity
                    );
                @endphp

                <article
                    class="room-card bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm"
                    data-search="{{ $searchText }}"
                >

                    <div class="relative h-64 overflow-hidden">

                        <img
                            src="{{ $roomImage }}"
                            alt="{{ $roomName }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >

                        <div class="absolute top-4 left-4 bg-white/95 text-blue-700 text-xs font-bold px-4 py-2 rounded-full shadow">
                            {{ $hotelSource }}
                        </div>

                        <div class="absolute bottom-4 left-4 bg-slate-900/70 text-white text-xs font-semibold px-3 py-2 rounded-lg">
                            {{ $roomType }} Room
                        </div>

                    </div>


                    <div class="p-6">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <p class="text-xs text-blue-600 font-bold uppercase tracking-wide">
                                    {{ $hotelName }}
                                </p>

                                <h3 class="text-xl font-extrabold text-slate-900 mt-2">
                                    {{ $roomName }}
                                </h3>

                                <p class="text-sm text-slate-500 mt-2">
                                    {{ $hotelCity }}
                                </p>
                            </div>

                            <div class="bg-blue-50 text-blue-700 px-3 py-2 rounded-xl text-xs font-bold whitespace-nowrap">
                                {{ $roomType }}
                            </div>

                        </div>


                        <p class="text-sm text-slate-500 leading-6 mt-4">
                            {{ $description }}
                        </p>


                        <div class="grid grid-cols-2 gap-3 mt-5">

                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400">Kapasitas</p>
                                <p class="font-bold text-sm mt-1">
                                    {{ $capacity }} Orang
                                </p>
                            </div>

                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400">Kamar tersedia</p>
                                <p class="font-bold text-sm mt-1">
                                    {{ $totalRooms }} Kamar
                                </p>
                            </div>

                        </div>


                        <div class="border-t border-slate-100 mt-6 pt-5 flex items-end justify-between gap-3">

                            <div>
                                <p class="text-xs text-slate-400 mb-1">
                                    Harga per malam
                                </p>

                                <p class="text-xl font-extrabold text-blue-600">
                                    Rp{{ number_format($price, 0, ',', '.') }}
                                </p>
                            </div>

                            <a
    href="{{ route('booking.create', [
        'hotel_source' => $hotelSource === 'Hotel A' ? 'hotel_a' : 'hotel_b',
        'room_id' => $room['id']
    ]) }}"
    class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl text-sm font-bold">
    Pilih Kamar
</a>

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full bg-white rounded-2xl p-12 text-center">
                    <div class="text-5xl mb-4">🏨</div>

                    <h3 class="text-xl font-bold text-slate-800">
                        Belum ada kamar tersedia
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Data kamar dari Hotel A dan Hotel B belum ditemukan.
                    </p>

                    <a href="/hotels"
                       class="inline-block mt-5 bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold">
                        Lihat Hotel
                    </a>
                </div>

            @endforelse

        </div>


        {{-- EMPTY SEARCH --}}
        <div id="noResult" class="hidden text-center py-16">

            <div class="text-5xl mb-4">🔎</div>

            <h3 class="text-xl font-bold text-slate-800">
                Kamar tidak ditemukan
            </h3>

            <p class="text-slate-500 mt-2">
                Coba gunakan kata pencarian yang berbeda.
            </p>

        </div>

    </main>


    {{-- FOOTER --}}
    <footer class="bg-slate-950 text-white mt-10">

        <div class="max-w-7xl mx-auto px-6 py-12">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div>
                    <h2 class="text-2xl font-extrabold">
                        traveloka<span class="text-blue-400">.</span>
                    </h2>

                    <p class="text-slate-400 text-sm leading-7 mt-4 max-w-sm">
                        Temukan pengalaman menginap yang nyaman
                        dengan pilihan kamar dari berbagai hotel.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Navigasi</h3>

                    <div class="flex flex-col gap-3 text-sm text-slate-400">
                        <a href="/" class="hover:text-white">Beranda</a>
                        <a href="/hotels" class="hover:text-white">Daftar Hotel</a>
                        <a href="/rooms" class="hover:text-white">Daftar Kamar</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Informasi</h3>

                    <p class="text-sm text-slate-400 leading-7">
                        Platform pemesanan hotel yang menghubungkan
                        beberapa sistem hotel melalui REST API.
                    </p>
                </div>

            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} Traveloka. All rights reserved.
            </div>

        </div>

    </footer>


    {{-- SEARCH SCRIPT --}}
    <script>
        function filterRooms() {
            const keyword = document
                .getElementById('roomSearch')
                .value
                .toLowerCase()
                .trim();

            const cards = document.querySelectorAll('.room-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const searchText = card.dataset.search || '';
                const isMatch = searchText.includes(keyword);

                card.style.display = isMatch ? '' : 'none';

                if (isMatch) {
                    visibleCount++;
                }
            });

            document.getElementById('roomCount').textContent = visibleCount;

            document.getElementById('noResult')
                .classList.toggle('hidden', visibleCount !== 0);
        }

        document.getElementById('roomSearch')
            .addEventListener('input', filterRooms);
    </script>

</body>
</html>

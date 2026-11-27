
@extends('layouts.app')

@section('title', 'Traveloka - Booking Hotel')

@section('content')

{{-- ===================================================== --}}
{{-- HERO SECTION --}}
{{-- ===================================================== --}}

<section id="beranda" class="relative min-h-[580px] overflow-hidden">

    <img
        src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=2000&q=90"
        alt="Hotel resort mewah"
        class="absolute inset-0 h-full w-full object-cover"
    >

    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/40 to-transparent"></div>

    <div class="relative mx-auto max-w-7xl px-5 pb-44 pt-24 lg:px-8">

        <div class="max-w-2xl text-white">

            <span class="inline-block rounded-full border border-white/30 bg-white/20 px-5 py-2 text-sm font-semibold backdrop-blur">
                ✨ Partner Perjalanan Anda
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-tight md:text-6xl">
                Liburan Lebih Nyaman,
                <span class="text-orange-400">
                    Menginap Lebih Berkesan.
                </span>
            </h1>

            <p class="mt-5 max-w-xl text-base leading-8 text-white/85 md:text-lg">
                Temukan berbagai pilihan hotel terbaik, bandingkan harga,
                dan pesan kamar dengan mudah melalui satu platform.
            </p>

            <a href="#hotel"
                class="mt-8 inline-flex items-center gap-2 rounded-xl bg-orange-500 px-7 py-4 text-sm font-bold text-white shadow-lg transition hover:bg-orange-600">
                Jelajahi Hotel
                <span>→</span>
            </a>

        </div>

    </div>

</section>


{{-- ===================================================== --}}
{{-- FORM PENCARIAN HOTEL --}}
{{-- ===================================================== --}}

<section class="relative z-10 mx-auto -mt-28 max-w-7xl px-5 lg:px-8">

    <div class="rounded-3xl bg-white p-7 shadow-2xl">

        <div class="mb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">
                Temukan Penginapan
            </span>

            <h2 class="mt-2 text-2xl font-extrabold text-slate-900">
                Mau Menginap di Mana?
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Masukkan informasi perjalanan untuk menemukan hotel terbaik.
            </p>
        </div>

        <form action="#hotel" method="GET"
            class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Destinasi
                </label>

                <input
                    type="text"
                    name="lokasi"
                    placeholder="Kota atau nama hotel"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm outline-none transition focus:border-blue-500 focus:bg-white"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Check-in
                </label>

                <input
                    type="date"
                    name="check_in"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm outline-none transition focus:border-blue-500 focus:bg-white"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Check-out
                </label>

                <input
                    type="date"
                    name="check_out"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm outline-none transition focus:border-blue-500 focus:bg-white"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Jumlah Tamu
                </label>

                <select
                    name="tamu"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm outline-none transition focus:border-blue-500 focus:bg-white"
                >
                    <option value="1">1 Tamu</option>
                    <option value="2" selected>2 Tamu</option>
                    <option value="3">3 Tamu</option>
                    <option value="4">4 Tamu</option>
                    <option value="5">5 Tamu</option>
                </select>
            </div>

            <div class="md:col-span-2 lg:col-span-4">

                <button
                    type="submit"
                    class="w-full rounded-xl bg-orange-500 px-6 py-4 font-bold text-white shadow-lg transition hover:bg-orange-600"
                >
                    🔍 Cari Hotel Sekarang
                </button>

            </div>

        </form>

    </div>

</section>


{{-- ===================================================== --}}
{{-- KEUNGGULAN --}}
{{-- ===================================================== --}}

<section id="keunggulan"
    class="mx-auto max-w-7xl px-5 py-16 lg:px-8">

    <div class="mb-9 text-center">

        <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-blue-600">
            Mengapa Memilih Kami?
        </span>

        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 md:text-3xl">
            Pengalaman Menginap Lebih Mudah
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500">
            Semua kebutuhan perjalanan dan pemesanan hotel dalam satu platform.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        {{-- KEUNGGULAN 1 --}}
        <div class="group flex items-center gap-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-100 hover:shadow-xl">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.7">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 9h1m-1 4h1m-1 4h1m8-3h1m-1 4h1"/>

                </svg>

            </div>

            <div>
                <h3 class="text-base font-extrabold text-slate-800">
                    Banyak Pilihan Hotel
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Jelajahi pilihan hotel dari berbagai penyedia.
                </p>
            </div>

        </div>


        {{-- KEUNGGULAN 2 --}}
        <div class="group flex items-center gap-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-100 hover:shadow-xl">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-500 transition group-hover:bg-orange-500 group-hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.7">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V6m0 10v2"/>

                    <circle cx="12" cy="12" r="9"/>

                </svg>

            </div>

            <div>
                <h3 class="text-base font-extrabold text-slate-800">
                    Harga Lebih Transparan
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Bandingkan harga kamar sebelum memesan.
                </p>
            </div>

        </div>


        {{-- KEUNGGULAN 3 --}}
        <div class="group flex items-center gap-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-100 hover:shadow-xl">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.7">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>

                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m9 12 2 2 4-4"/>

                </svg>

            </div>

            <div>
                <h3 class="text-base font-extrabold text-slate-800">
                    Pemesanan Praktis
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Pesan hotel melalui satu sistem terintegrasi.
                </p>
            </div>

        </div>

    </div>

</section>


{{-- ===================================================== --}}
{{-- HOTEL POPULER --}}
{{-- ===================================================== --}}

<section id="hotel" class="bg-white py-20">

    <div class="mx-auto max-w-7xl px-5 lg:px-8">

        <div class="mb-10">

            <span class="text-xs font-extrabold uppercase tracking-widest text-blue-600">
                Pilihan Terbaik
            </span>

            <h2 class="mt-3 text-3xl font-extrabold text-slate-900">
                Hotel Populer
            </h2>

            <p class="mt-3 text-sm text-slate-500">
                Temukan penginapan yang cocok untuk perjalananmu.
            </p>

        </div>


        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">


            {{-- HOTEL A --}}
            <article class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="relative h-60 overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=85"
                        alt="Hotel A"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                    >

                    <span class="absolute left-4 top-4 rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white">
                        HOTEL A
                    </span>

                </div>

                <div class="p-5">

                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400">
                            PENYEDIA A
                        </span>

                        <span class="text-sm font-bold text-orange-500">
                            ★ 4.8
                        </span>
                    </div>

                    <h3 class="mt-2 text-xl font-extrabold text-slate-800">
                        Hotel A
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        📍 Bondowoso, Jawa Timur
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-4">

                        <p class="text-xs text-slate-400">
                            Harga mulai dari
                        </p>

                        <p class="mt-1 text-xl font-extrabold text-blue-700">
                            Rp300.000
                            <span class="text-xs font-normal text-slate-400">
                                / malam
                            </span>
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Harga contoh untuk tampilan.
                        </p>

                    </div>

                </div>

            </article>


            {{-- HOTEL B --}}
            <article class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="relative h-60 overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=900&q=85"
                        alt="Hotel B"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                    >

                    <span class="absolute left-4 top-4 rounded-lg bg-orange-500 px-3 py-2 text-xs font-bold text-white">
                        HOTEL B
                    </span>

                </div>

                <div class="p-5">

                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400">
                            PENYEDIA B
                        </span>

                        <span class="text-sm font-bold text-orange-500">
                            ★ 4.7
                        </span>
                    </div>

                    <h3 class="mt-2 text-xl font-extrabold text-slate-800">
                        Hotel B
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        📍 Bondowoso, Jawa Timur
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-4">

                        <p class="text-xs text-slate-400">
                            Harga mulai dari
                        </p>

                        <p class="mt-1 text-xl font-extrabold text-blue-700">
                            Rp300.000
                            <span class="text-xs font-normal text-slate-400">
                                / malam
                            </span>
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Harga contoh untuk tampilan.
                        </p>

                    </div>

                </div>

            </article>


            {{-- SEMUA HOTEL --}}
            <article class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="relative h-60 overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=85"
                        alt="Pilihan hotel"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                    >

                    <span class="absolute left-4 top-4 rounded-lg bg-purple-600 px-3 py-2 text-xs font-bold text-white">
                        TRAVELOKA
                    </span>

                </div>

                <div class="p-5">

                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400">
                            AGREGATOR
                        </span>

                        <span class="text-sm font-bold text-purple-600">
                            Pilihan Hotel
                        </span>
                    </div>

                    <h3 class="mt-2 text-xl font-extrabold text-slate-800">
                        Semua Hotel
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        📍 Berbagai lokasi
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-4">

                        <p class="text-sm font-bold text-purple-700">
                            Gabungan Hotel A dan Hotel B
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Menunggu integrasi API.
                        </p>

                    </div>

                </div>

            </article>

        </div>

    </div>

</section>


{{-- ===================================================== --}}
{{-- BANNER PROMO --}}
{{-- ===================================================== --}}

<section class="mx-auto max-w-7xl px-5 py-20 lg:px-8">

    <div class="relative overflow-hidden rounded-3xl">

        <img
            src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1800&q=90"
            alt="Kolam renang resort"
            class="absolute inset-0 h-full w-full object-cover"
        >

        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/90 via-blue-900/70 to-transparent"></div>

        <div class="relative max-w-2xl px-8 py-16 text-white md:px-14 md:py-20">

            <span class="rounded-full bg-orange-500 px-4 py-2 text-xs font-bold">
                SPECIAL OFFER
            </span>

            <h2 class="mt-6 text-3xl font-extrabold leading-tight md:text-5xl">
                Rencanakan Liburanmu Bersama Kami
            </h2>

            <p class="mt-5 max-w-lg text-sm leading-7 text-blue-100">
                Jelajahi pilihan hotel dari berbagai penyedia dan
                temukan pengalaman menginap yang berkesan.
            </p>

            <a href="#hotel"
                class="mt-8 inline-block rounded-xl bg-orange-500 px-7 py-4 text-sm font-bold text-white transition hover:bg-orange-600">
                Jelajahi Hotel →
            </a>

        </div>

    </div>

</section>

@endsection

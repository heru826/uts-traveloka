
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Traveloka')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">

            {{-- LOGO --}}
            <a href="/" class="text-2xl font-extrabold tracking-tight text-blue-700">
                traveloka<span class="text-orange-500">.</span>
            </a>

            {{-- MENU DESKTOP --}}
            <div class="hidden items-center gap-8 text-sm font-semibold md:flex">
                <a href="/" class="nav-link text-blue-700 hover:text-blue-800">
                    Beranda
                </a>

                <a href="/#hotel" class="nav-link text-slate-600 hover:text-blue-700">
                    Hotel
                </a>

                <a href="/#keunggulan" class="nav-link text-slate-600 hover:text-blue-700">
                    Keunggulan
                </a>

                <a href="/#tentang" class="nav-link text-slate-600 hover:text-blue-700">
                    Tentang Kami
                </a>
            </div>

            {{-- TOMBOL DESKTOP --}}
            <div class="hidden items-center gap-3 md:flex">
                <a href="/#masuk"
                   class="rounded-xl px-4 py-2.5 text-sm font-bold text-blue-700 transition hover:bg-blue-50">
                    Masuk
                </a>

                <a href="/#daftar"
                   class="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-800">
                    Daftar
                </a>
            </div>

            {{-- TOMBOL MENU MOBILE --}}
            <button
                id="mobile-menu-button"
                type="button"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition hover:bg-slate-100 md:hidden"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
            >
                <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg"
                     class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </nav>

        {{-- MENU MOBILE --}}
        <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-5 py-5 md:hidden">

            <div class="flex flex-col gap-1 text-sm font-semibold">

                <a href="/" class="rounded-lg px-4 py-3 text-blue-700 hover:bg-blue-50">
                    Beranda
                </a>

                <a href="/#hotel" class="rounded-lg px-4 py-3 text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                    Hotel
                </a>

                <a href="/#keunggulan" class="rounded-lg px-4 py-3 text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                    Keunggulan
                </a>

                <a href="/#tentang" class="rounded-lg px-4 py-3 text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                    Tentang Kami
                </a>

                <div class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                    <a href="/#masuk" class="rounded-xl border border-blue-700 py-3 text-center font-bold text-blue-700">
                        Masuk
                    </a>

                    <a href="/#daftar" class="rounded-xl bg-blue-700 py-3 text-center font-bold text-white">
                        Daftar
                    </a>
                </div>

            </div>
        </div>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer id="tentang" class="mt-10 bg-slate-950 px-5 py-14 text-white lg:px-8">
        <div class="mx-auto max-w-7xl">

            <div class="grid gap-10 md:grid-cols-3">

                <div>
                    <h2 class="text-2xl font-extrabold">
                        traveloka<span class="text-orange-500">.</span>
                    </h2>

                    <p class="mt-4 max-w-sm text-sm leading-7 text-slate-400">
                        Temukan pengalaman menginap terbaik dengan pilihan hotel
                        dari berbagai penyedia dalam satu platform.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold">Navigasi</h3>

                    <div class="mt-4 flex flex-col gap-3 text-sm text-slate-400">
                        <a href="/" class="transition hover:text-white">Beranda</a>
                        <a href="/#hotel" class="transition hover:text-white">Daftar Hotel</a>
                        <a href="/#keunggulan" class="transition hover:text-white">Keunggulan</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold">Tentang Project</h3>

                    <p class="mt-4 text-sm leading-7 text-slate-400">
                        Project UTS Pemrograman Integratif.
                        Sistem pemesanan hotel yang mengintegrasikan
                        Hotel A dan Hotel B.
                    </p>
                </div>

            </div>

            <div class="mt-10 border-t border-slate-800 pt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Traveloka. All rights reserved.
            </div>

        </div>
    </footer>

    {{-- JAVASCRIPT NAVBAR MOBILE --}}
    <script>
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        menuButton.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.toggle('hidden');

            openIcon.classList.toggle('hidden', !isHidden);
            closeIcon.classList.toggle('hidden', isHidden);

            menuButton.setAttribute('aria-expanded', String(!isHidden));
        });

        // Tutup menu setelah salah satu tautan dipilih.
        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    </script>

</body>
</html>

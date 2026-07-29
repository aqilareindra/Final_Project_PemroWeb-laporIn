<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="themeManager()" x-init="initTheme()"
    :class="{ 'dark': darkMode }">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laporin') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function themeManager() {
            return {
                darkMode: false,

                initTheme() {
                    const savedTheme = localStorage.getItem('theme');

                    if (savedTheme === 'dark') {
                        this.darkMode = true;
                    } else if (savedTheme === 'light') {
                        this.darkMode = false;
                    } else {
                        this.darkMode = window.matchMedia(
                            '(prefers-color-scheme: dark)'
                        ).matches;
                    }
                },

                toggleTheme() {
                    this.darkMode = !this.darkMode;

                    localStorage.setItem(
                        'theme',
                        this.darkMode ? 'dark' : 'light'
                    );
                }
            }
        }
    </script>

</head>


<body
    class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200">

    <div class="min-h-screen flex flex-col">


        {{-- NAVBAR --}}
        <nav class="border-b border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-950/90 backdrop-blur">

            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="h-16 flex items-center justify-between">


                    {{-- LOGO --}}
                    <a href="{{ url('/') }}" class="flex items-center gap-2">

                        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center">

                            <span class="text-white font-bold text-lg">
                                L
                            </span>

                        </div>

                        <span class="text-xl font-bold tracking-tight">
                            Laporin
                        </span>

                    </a>


                    {{-- NAVIGATION --}}
                    <div class="flex items-center gap-3">


                        {{-- THEME TOGGLE --}}
                        <button @click="toggleTheme()" type="button"
                            class="w-10 h-10 flex items-center justify-center rounded-lg
                            text-slate-600 hover:bg-slate-100
                            dark:text-slate-300 dark:hover:bg-slate-800
                            transition"
                            title="Ganti tema">

                            {{-- Sun --}}
                            <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364-.707.707M6.343 17.657l-.707.707m12.728 0-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />

                            </svg>


                            {{-- Moon --}}
                            <svg x-show="!darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />

                            </svg>

                        </button>


                        @auth

                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    class="hidden sm:inline-flex px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                    class="hidden sm:inline-flex px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                                    Dashboard
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                Login
                            </a>

                            <a href="{{ route('register') }}"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                                Register
                            </a>

                        @endauth

                    </div>

                </div>

            </div>

        </nav>


        {{-- MAIN --}}
        <main class="flex-1">


            {{-- HERO --}}
            <section class="relative overflow-hidden">

            <div class="max-w-5xl mx-auto px-6 pt-20 pb-16 text-center">

                <!-- Badge -->
                <div class="inline-flex items-center px-3 py-1 rounded-full
                    bg-blue-50 dark:bg-blue-900/30
                    text-blue-700 dark:text-blue-400
                    text-sm font-medium
                    border border-blue-100 dark:border-blue-800"
                >
                    Sistem Pelaporan Fasilitas Kampus
                </div>


                <!-- Title -->
                <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight
                    text-slate-900 dark:text-white"
                >
                    Laporkan Masalah Fasilitas Kampus
                    <span class="text-blue-600">
                        dengan Mudah
                    </span>
                </h1>


                    <p class="mt-6 text-lg text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mx-auto">

                        Sampaikan laporan kerusakan atau permasalahan fasilitas kampus
                        secara cepat dan terstruktur. Pantau perkembangan laporan
                        hingga proses penanganannya selesai.

                    </p>


                    {{-- CTA --}}
                    <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">

                        @auth

                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    class="inline-flex justify-center items-center px-6 py-3
                                    bg-blue-600 hover:bg-blue-700
                                    text-white font-medium rounded-lg shadow-sm transition">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('reports.create') }}"
                                    class="inline-flex justify-center items-center px-6 py-3
                                    bg-blue-600 hover:bg-blue-700
                                    text-white font-medium rounded-lg shadow-sm transition">
                                    Buat Laporan
                                </a>

                                <a href="{{ route('reports.index') }}"
                                    class="inline-flex justify-center items-center px-6 py-3
                                    border border-slate-300 dark:border-slate-700
                                    text-slate-700 dark:text-slate-200
                                    hover:bg-slate-100 dark:hover:bg-slate-800
                                    font-medium rounded-lg transition">
                                    Lihat Laporan Saya
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex justify-center items-center px-6 py-3
                                bg-blue-600 hover:bg-blue-700
                                text-white font-medium rounded-lg shadow-sm transition">
                                Mulai Melapor
                            </a>

                            <a href="{{ route('register') }}"
                                class="inline-flex justify-center items-center px-6 py-3
                                border border-slate-300 dark:border-slate-700
                                text-slate-700 dark:text-slate-200
                                hover:bg-slate-100 dark:hover:bg-slate-800
                                font-medium rounded-lg transition">
                                Buat Akun
                            </a>

                        @endauth

                    </div>

                </div>

            </section>


            {{-- FEATURES --}}
            <section class="max-w-6xl mx-auto px-6 lg:px-8 pb-20">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">


                    {{-- FEATURE 1 --}}
                    <div
                        class="bg-white dark:bg-slate-900
                        border border-slate-200 dark:border-slate-800
                        rounded-xl p-6">

                        <div
                            class="w-10 h-10 rounded-lg
                            bg-blue-50 dark:bg-blue-900/30
                            text-blue-600 dark:text-blue-400
                            flex items-center justify-center mb-5">

                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 20h9M12 4h9M4 9h16M4 15h16" />

                            </svg>

                        </div>

                        <h3 class="text-lg font-semibold">
                            Buat Laporan
                        </h3>

                        <p class="mt-2 text-slate-600 dark:text-slate-400 leading-relaxed">
                            Kirim laporan dengan informasi lokasi, kategori,
                            deskripsi, dan foto sebagai bukti pendukung.
                        </p>

                    </div>


                    {{-- FEATURE 2 --}}
                    <div
                        class="bg-white dark:bg-slate-900
                        border border-slate-200 dark:border-slate-800
                        rounded-xl p-6">

                        <div
                            class="w-10 h-10 rounded-lg
                            bg-blue-50 dark:bg-blue-900/30
                            text-blue-600 dark:text-blue-400
                            flex items-center justify-center mb-5">

                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 12h16M12 4v16" />

                            </svg>

                        </div>

                        <h3 class="text-lg font-semibold">
                            Diproses Admin
                        </h3>

                        <p class="mt-2 text-slate-600 dark:text-slate-400 leading-relaxed">
                            Setiap laporan akan ditinjau dan diproses oleh admin
                            berdasarkan kondisi fasilitas yang dilaporkan.
                        </p>

                    </div>


                    {{-- FEATURE 3 --}}
                    <div
                        class="bg-white dark:bg-slate-900
                        border border-slate-200 dark:border-slate-800
                        rounded-xl p-6">

                        <div
                            class="w-10 h-10 rounded-lg
                            bg-blue-50 dark:bg-blue-900/30
                            text-blue-600 dark:text-blue-400
                            flex items-center justify-center mb-5">

                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />

                            </svg>

                        </div>

                        <h3 class="text-lg font-semibold">
                            Pantau Status
                        </h3>

                        <p class="mt-2 text-slate-600 dark:text-slate-400 leading-relaxed">
                            Pantau perkembangan laporan melalui status
                            Menunggu, Diproses, hingga Selesai.
                        </p>

                    </div>

                </div>

            </section>

        </main>


        {{-- FOOTER --}}
        <footer class="border-t border-slate-200 dark:border-slate-800">

            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6 text-center">

                <p class="text-sm text-slate-500 dark:text-slate-400">

                    © {{ date('Y') }} Laporin · Sistem Pelaporan Fasilitas Kampus

                </p>

            </div>

        </footer>


    </div>

</body>

</html>

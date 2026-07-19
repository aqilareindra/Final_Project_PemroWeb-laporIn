<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LaporIn</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 dark:bg-gray-900">

    <div class="min-h-screen flex items-center justify-center px-6">

        <div class="max-w-3xl w-full text-center">

            <h1 class="text-5xl font-extrabold text-blue-600">
                LaporIn
            </h1>

            <p class="mt-5 text-xl text-gray-700 dark:text-gray-300">
                Sistem Pelaporan Fasilitas Kampus
            </p>

            <p class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                Laporkan kerusakan atau permasalahan fasilitas kampus dengan mudah.
                Setiap laporan akan diproses oleh admin hingga statusnya selesai.
            </p>

            <div class="mt-10 flex justify-center gap-4">

                @auth

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">

                            Dashboard Admin

                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">

                            Dashboard

                        </a>

                    @endif

                @else

                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">

                        Login

                    </a>

                    <a href="{{ route('register') }}"
                        class="px-6 py-3 border border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400 rounded-lg hover:bg-blue-600 hover:text-white transition">

                        Register

                    </a>

                @endauth

            </div>

            <div class="mt-16 grid md:grid-cols-3 gap-6">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">

                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                        📄 Laporkan
                    </h3>

                    <p class="mt-3 text-gray-600 dark:text-gray-400">
                        Kirim laporan lengkap dengan lokasi, kategori, deskripsi, dan foto.
                    </p>

                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">

                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                        🔄 Diproses
                    </h3>

                    <p class="mt-3 text-gray-600 dark:text-gray-400">
                        Admin akan meninjau setiap laporan dan memperbarui statusnya.
                    </p>

                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">

                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                        ✅ Selesai
                    </h3>

                    <p class="mt-3 text-gray-600 dark:text-gray-400">
                        Pantau perkembangan laporan hingga fasilitas selesai diperbaiki.
                    </p>

                </div>

            </div>

            <footer class="mt-16 text-gray-500 dark:text-gray-400 text-sm">

                © {{ date('Y') }} LaporIn • Sistem Pelaporan Fasilitas Kampus

            </footer>

        </div>

    </div>

</body>

</html>
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-8">

                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    Selamat Datang, Admin
                </h1>

                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Kelola seluruh laporan fasilitas kampus melalui dashboard ini.
                    Pantau perkembangan laporan dan ubah status penanganan sesuai kebutuhan.
                </p>

            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mt-8">

                <div
                    class="bg-blue-600 rounded-xl p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <h3 class="text-lg font-semibold">
                        Total Laporan
                    </h3>

                    <p class="text-5xl font-bold mt-6">
                        {{ $totalReports }}
                    </p>

                </div>

                <div
                    class="bg-yellow-500 rounded-xl p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <h3 class="text-lg font-semibold">
                        Menunggu
                    </h3>

                    <p class="text-5xl font-bold mt-6">
                        {{ $pendingReports }}
                    </p>

                </div>

                <div
                    class="bg-indigo-600 rounded-xl p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <h3 class="text-lg font-semibold">
                        Diproses
                    </h3>

                    <p class="text-5xl font-bold mt-6">
                        {{ $processingReports }}
                    </p>

                </div>

                <div
                    class="bg-green-600 rounded-xl p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <h3 class="text-lg font-semibold">
                        Selesai
                    </h3>

                    <p class="text-5xl font-bold mt-6">
                        {{ $finishedReports }}
                    </p>

                </div>

            </div>

            {{-- Button --}}
            <div class="mt-8 flex justify-end">

                <a href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">

                    Kelola Laporan →

                </a>

            </div>

        </div>

    </div>

</x-app-layout>
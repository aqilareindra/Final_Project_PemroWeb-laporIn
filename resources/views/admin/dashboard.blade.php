<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-5">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Selamat Datang, Admin
                </h1>
                
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <div class="bg-blue-600 rounded-xl p-6 text-white">
                <h3 class="text-lg font-semibold">
                    Total Laporan
                </h3>

                <p class="text-4xl font-bold mt-4">
                    {{ $totalReports }}
                </p>
            </div>

            <div class="bg-yellow-500 rounded-xl p-6 text-white">
                <h3 class="text-lg font-semibold">
                    Menunggu
                </h3>

                <p class="text-4xl font-bold mt-4">
                    {{ $pendingReports }}
                </p>
            </div>

            <div class="bg-indigo-600 rounded-xl p-6 text-white">
                <h3 class="text-lg font-semibold">
                    Diproses
                </h3>

                <p class="text-4xl font-bold mt-4">
                    {{ $processingReports }}
                </p>
            </div>

            <div class="bg-green-600 rounded-xl p-6 text-white">
                <h3 class="text-lg font-semibold">
                    Selesai
                </h3>

                <p class="text-4xl font-bold mt-4">
                    {{ $finishedReports }}
                </p>
            </div>

        </div>

        <div class="mt-8">

            <a href="{{ route('admin.reports.index') }}"
                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                Kelola Laporan
            </a>

        </div>

    </div>

</x-app-layout>

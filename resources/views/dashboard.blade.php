<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Selamat Datang, {{ auth()->user()->name }} 👋
                </h1>

                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    Silakan pilih menu yang ingin Anda gunakan.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    <a href="{{ route('reports.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        📝 Buat Laporan
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition">
                        📄 Laporan Saya
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>

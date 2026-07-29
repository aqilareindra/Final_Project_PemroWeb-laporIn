<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Dashboard
        </h2>
    </x-slot>


    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-300 dark:border-slate-700
                rounded-2xl shadow-sm p-8">

                <h1 class="text-3xl font-bold text-slate-900 dark:text-slate-100">
                    Selamat Datang, {{ auth()->user()->name }}
                </h1>

                <p class="mt-3 text-slate-600 dark:text-slate-300 max-w-2xl">
                    Laporkan masalah fasilitas kampus dengan mudah dan pantau
                    perkembangan laporan Anda melalui halaman ini.
                </p>


                {{-- Action Buttons --}}
                <div class="mt-8 flex flex-col sm:flex-row gap-3">

                    {{-- Buat Laporan --}}
                    <a href="{{ route('reports.create') }}"
                        class="inline-flex items-center justify-center
                        px-6 py-3
                        bg-blue-600 hover:bg-blue-700
                        text-white font-medium
                        rounded-xl
                        shadow-sm
                        transition">

                        Buat Laporan

                    </a>


                    {{-- Laporan Saya --}}
                    <a href="{{ route('reports.index') }}"
                        class="inline-flex items-center justify-center
                        px-6 py-3
                        border border-slate-300 dark:border-slate-600
                        text-slate-700 dark:text-slate-200
                        hover:bg-slate-100 dark:hover:bg-slate-700
                        font-medium
                        rounded-xl
                        transition">

                        Laporan Saya

                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
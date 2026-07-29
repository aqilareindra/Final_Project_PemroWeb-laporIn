<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div
                class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-2xl shadow-sm p-8">

                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">
                    Selamat Datang, Admin
                </h1>

                <p class="mt-3 max-w-3xl text-slate-600 dark:text-slate-300 leading-relaxed">
                    Kelola seluruh laporan fasilitas kampus melalui dashboard ini.
                    Pantau perkembangan laporan dan ubah status penanganan sesuai kebutuhan.
                </p>

            </div>


            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mt-8">

                {{-- Total Laporan --}}
                <div
                    class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-2xl p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                    <h3 class="text-base font-semibold text-slate-600 dark:text-slate-300">
                        Total Laporan
                    </h3>

                    <p class="text-4xl font-bold mt-7 text-blue-600 dark:text-blue-400">
                        {{ $totalReports }}
                    </p>

                </div>


                {{-- Menunggu --}}
                <div
                    class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-2xl p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                    <h3 class="text-base font-semibold text-slate-600 dark:text-slate-300">
                        Menunggu
                    </h3>

                    <p class="text-4xl font-bold mt-7 text-amber-500 dark:text-amber-400">
                        {{ $pendingReports }}
                    </p>

                </div>


                {{-- Diproses --}}
                <div
                    class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-2xl p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                    <h3 class="text-base font-semibold text-slate-600 dark:text-slate-300">
                        Diproses
                    </h3>

                    <p class="text-4xl font-bold mt-7 text-indigo-600 dark:text-indigo-400">
                        {{ $processingReports }}
                    </p>

                </div>


                {{-- Selesai --}}
                <div
                    class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-2xl p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                    <h3 class="text-base font-semibold text-slate-600 dark:text-slate-300">
                        Selesai
                    </h3>

                    <p class="text-4xl font-bold mt-7 text-green-600 dark:text-green-400">
                        {{ $finishedReports }}
                    </p>

                </div>

            </div>


            {{-- Action --}}
            <div class="mt-8 flex justify-end">

                <a href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3
                    bg-blue-600 hover:bg-blue-700
                    text-white font-semibold
                    rounded-xl shadow-sm
                    transition duration-200">

                    Kelola Laporan

                    <span aria-hidden="true">
                        →
                    </span>

                </a>

            </div>

        </div>
    </div>

</x-app-layout>

<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Detail Laporan
        </h2>

    </x-slot>


    <div class="py-8">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Back Button --}}
            <div class="mb-6">

                <a href="{{ route('reports.index') }}"
                    class="inline-flex items-center
                    text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium
                    transition">

                    ← Kembali ke Laporan Saya

                </a>

            </div>


            {{-- Main Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl
                shadow-sm
                p-6 sm:p-8">


                {{-- Main Information --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">


                    {{-- Photo --}}
                    <div>

                        <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-3">
                            Foto Laporan
                        </h3>

                        <div
                            class="bg-slate-50 dark:bg-slate-700/50
                            border border-slate-200 dark:border-slate-600
                            rounded-xl p-3">

                            <img src="{{ asset('storage/' . $report->photo) }}"
                                alt="Foto laporan {{ $report->location }}"
                                class="rounded-lg w-full object-cover">

                        </div>

                    </div>


                    {{-- Detail --}}
                    <div class="space-y-6">


                        {{-- Lokasi --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Lokasi
                            </h3>

                            <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">
                                {{ $report->location }}
                            </p>

                        </div>


                        {{-- Kategori --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Kategori
                            </h3>

                            <p class="mt-1 text-base font-medium text-slate-900 dark:text-slate-100">
                                {{ $report->category }}
                            </p>

                        </div>


                        {{-- Status --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Status
                            </h3>

                            <div class="mt-2">

                                @if ($report->status == 'Menunggu')

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full
                                        text-sm font-semibold
                                        bg-amber-100 text-amber-700
                                        dark:bg-amber-900/30 dark:text-amber-400">

                                        {{ $report->status }}

                                    </span>


                                @elseif ($report->status == 'Diproses')

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full
                                        text-sm font-semibold
                                        bg-indigo-100 text-indigo-700
                                        dark:bg-indigo-900/30 dark:text-indigo-400">

                                        {{ $report->status }}

                                    </span>


                                @else

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full
                                        text-sm font-semibold
                                        bg-green-100 text-green-700
                                        dark:bg-green-900/30 dark:text-green-400">

                                        {{ $report->status }}

                                    </span>

                                @endif

                            </div>

                        </div>


                        {{-- Tanggal --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Tanggal Laporan
                            </h3>

                            <p class="mt-1 font-medium text-slate-900 dark:text-slate-100">
                                {{ $report->created_at->format('d M Y') }}
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $report->created_at->format('H:i') }}
                            </p>

                        </div>


                    </div>

                </div>


                {{-- Description --}}
                <div class="mt-8">

                    <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-2">
                        Deskripsi
                    </h3>

                    <div
                        class="bg-slate-50 dark:bg-slate-700/50
                        border border-slate-200 dark:border-slate-600
                        rounded-xl p-4">

                        <p class="text-slate-700 dark:text-slate-200 whitespace-pre-line">
                            {{ $report->description }}
                        </p>

                    </div>

                </div>


                {{-- User Actions --}}
                @if ($report->status === 'Menunggu')

                    <div
                        class="mt-8 pt-8
                        border-t border-slate-200 dark:border-slate-700">

                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                            Kelola Laporan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Laporan masih dalam status menunggu dan dapat diubah atau dihapus.
                        </p>


                        <div class="mt-5 flex flex-col sm:flex-row gap-3">


                            {{-- Edit --}}
                            <a href="{{ route('reports.edit', $report) }}"
                                class="inline-flex items-center justify-center
                                px-5 py-2.5
                                bg-amber-500 hover:bg-amber-600
                                text-white font-medium
                                rounded-xl
                                transition">

                                Edit Laporan

                            </a>


                            {{-- Delete --}}
                            <form
                                action="{{ route('reports.destroy', $report) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="w-full sm:w-auto
                                    inline-flex items-center justify-center
                                    px-5 py-2.5
                                    bg-red-600 hover:bg-red-700
                                    text-white font-medium
                                    rounded-xl
                                    transition">

                                    Hapus Laporan

                                </button>

                            </form>


                        </div>

                    </div>

                @endif


            </div>

        </div>

    </div>

</x-app-layout>
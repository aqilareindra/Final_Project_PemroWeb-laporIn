<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Detail Laporan
        </h2>
    </x-slot>


    <div class="py-8">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Back Button --}}
            <div class="mb-6">

                <a href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center
                    text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium transition">

                    ← Kembali ke Daftar Laporan

                </a>

            </div>


            {{-- Main Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl shadow-sm p-6 sm:p-8">

                <div class="space-y-8">


                    {{-- Pelapor --}}
                    <div>

                        <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                            Pelapor
                        </h3>

                        <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-slate-100">
                            {{ $report->user->name }}
                        </p>

                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                            {{ $report->user->email }}
                        </p>

                    </div>


                    {{-- Informasi Laporan --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        {{-- Lokasi --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Lokasi
                            </h3>

                            <p class="mt-1 text-base font-medium text-slate-900 dark:text-slate-100">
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


                        {{-- Tanggal --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Tanggal Laporan
                            </h3>

                            <p class="mt-1 text-base font-medium text-slate-900 dark:text-slate-100">
                                {{ $report->created_at->format('d M Y') }}
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $report->created_at->format('H:i') }}
                            </p>

                        </div>


                        {{-- Status --}}
                        <div>

                            <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                Status Saat Ini
                            </h3>

                            <div class="mt-2">

                                @if ($report->status == 'Menunggu')

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full text-sm font-semibold
                                        bg-amber-100 text-amber-700
                                        dark:bg-amber-900/30 dark:text-amber-400">

                                        {{ $report->status }}

                                    </span>

                                @elseif ($report->status == 'Diproses')

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full text-sm font-semibold
                                        bg-indigo-100 text-indigo-700
                                        dark:bg-indigo-900/30 dark:text-indigo-400">

                                        {{ $report->status }}

                                    </span>

                                @else

                                    <span
                                        class="inline-flex px-3 py-1
                                        rounded-full text-sm font-semibold
                                        bg-green-100 text-green-700
                                        dark:bg-green-900/30 dark:text-green-400">

                                        {{ $report->status }}

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- Deskripsi --}}
                    <div>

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


                    {{-- Foto --}}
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
                                class="rounded-lg w-full max-w-lg object-cover">

                        </div>

                    </div>


                    {{-- Update Status --}}
                    <div
                        class="border-t border-slate-200 dark:border-slate-700
                        pt-8">

                        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                            Perbarui Status Laporan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Ubah status laporan sesuai dengan perkembangan penanganan.
                        </p>


                        <form action="{{ route('admin.reports.update', $report) }}"
                            method="POST"
                            class="mt-5">

                            @csrf
                            @method('PUT')


                            <div class="flex flex-col sm:flex-row gap-3">

                                <select name="status"
                                    class="flex-1
                                    border border-slate-300 dark:border-slate-600
                                    rounded-xl px-4 py-2.5
                                    bg-white dark:bg-slate-900
                                    text-slate-700 dark:text-slate-200
                                    focus:border-blue-500 focus:ring-blue-500">

                                    <option value="Menunggu"
                                        {{ $report->status == 'Menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="Diproses"
                                        {{ $report->status == 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $report->status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                </select>


                                <button type="submit"
                                    class="px-6 py-2.5
                                    bg-blue-600 hover:bg-blue-700
                                    text-white font-medium
                                    rounded-xl
                                    transition">

                                    Update Status

                                </button>

                            </div>

                        </form>

                    </div>


                </div>

            </div>

        </div>

    </div>

</x-app-layout>
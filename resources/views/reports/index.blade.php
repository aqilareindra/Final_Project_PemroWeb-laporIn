<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
                Laporan Saya
            </h2>

            <a href="{{ route('reports.create') }}"
                class="inline-flex items-center justify-center
                px-5 py-2.5
                bg-blue-600 hover:bg-blue-700
                text-white font-medium
                rounded-xl
                shadow-sm
                transition">

                Buat Laporan

            </a>

        </div>

    </x-slot>


    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Back to Dashboard --}}
            <div class="mb-6">

                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center
                    text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium
                    transition">

                    ← Kembali ke Dashboard

                </a>

            </div>


            {{-- Main Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl
                shadow-sm
                overflow-hidden">


                {{-- Success Notification --}}
                @if (session('success'))

                    <div class="p-6 pb-0">

                        <div
                            class="rounded-xl
                            bg-green-50 dark:bg-green-900/20
                            border border-green-200 dark:border-green-800
                            text-green-700 dark:text-green-300
                            px-4 py-3">

                            {{ session('success') }}

                        </div>

                    </div>

                @endif


                {{-- Content --}}
                <div class="p-6">


                    @if ($reports->isEmpty())

                        {{-- Empty State --}}
                        <div class="text-center py-12">

                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">
                                Belum ada laporan
                            </h3>

                            <p class="mt-2 text-slate-500 dark:text-slate-400">
                                Anda belum memiliki laporan. Silakan buat laporan pertama Anda.
                            </p>

                            <a href="{{ route('reports.create') }}"
                                class="inline-flex items-center justify-center
                                mt-6
                                px-5 py-2.5
                                bg-blue-600 hover:bg-blue-700
                                text-white font-medium
                                rounded-xl
                                transition">

                                Buat Laporan

                            </a>

                        </div>


                    @else

                        {{-- Table --}}
                        <div class="overflow-x-auto">

                            <table class="min-w-full">

                                <thead>

                                    <tr class="border-b border-slate-200 dark:border-slate-700">

                                        <th
                                            class="px-4 py-4 text-left
                                            text-sm font-semibold
                                            text-slate-700 dark:text-slate-200">
                                            Lokasi
                                        </th>

                                        <th
                                            class="px-4 py-4 text-left
                                            text-sm font-semibold
                                            text-slate-700 dark:text-slate-200">
                                            Kategori
                                        </th>

                                        <th
                                            class="px-4 py-4 text-left
                                            text-sm font-semibold
                                            text-slate-700 dark:text-slate-200">
                                            Status
                                        </th>

                                        <th
                                            class="px-4 py-4 text-left
                                            text-sm font-semibold
                                            text-slate-700 dark:text-slate-200">
                                            Tanggal
                                        </th>

                                        <th
                                            class="px-4 py-4 text-center
                                            text-sm font-semibold
                                            text-slate-700 dark:text-slate-200">
                                            Aksi
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach ($reports as $report)

                                        <tr
                                            class="border-b border-slate-200 dark:border-slate-700
                                            hover:bg-slate-50 dark:hover:bg-slate-700/30
                                            transition">


                                            {{-- Lokasi --}}
                                            <td class="px-4 py-4 text-slate-800 dark:text-slate-200">
                                                {{ $report->location }}
                                            </td>


                                            {{-- Kategori --}}
                                            <td class="px-4 py-4 text-slate-800 dark:text-slate-200">
                                                {{ $report->category }}
                                            </td>


                                            {{-- Status --}}
                                            <td class="px-4 py-4">

                                                @if ($report->status == 'Menunggu')

                                                    <span
                                                        class="inline-flex
                                                        px-3 py-1
                                                        rounded-full
                                                        text-sm font-semibold
                                                        bg-amber-100 text-amber-700
                                                        dark:bg-amber-900/30 dark:text-amber-400">

                                                        {{ $report->status }}

                                                    </span>


                                                @elseif ($report->status == 'Diproses')

                                                    <span
                                                        class="inline-flex
                                                        px-3 py-1
                                                        rounded-full
                                                        text-sm font-semibold
                                                        bg-indigo-100 text-indigo-700
                                                        dark:bg-indigo-900/30 dark:text-indigo-400">

                                                        {{ $report->status }}

                                                    </span>


                                                @else

                                                    <span
                                                        class="inline-flex
                                                        px-3 py-1
                                                        rounded-full
                                                        text-sm font-semibold
                                                        bg-green-100 text-green-700
                                                        dark:bg-green-900/30 dark:text-green-400">

                                                        {{ $report->status }}

                                                    </span>

                                                @endif

                                            </td>


                                            {{-- Tanggal --}}
                                            <td class="px-4 py-4">

                                                <div class="font-medium text-slate-800 dark:text-slate-200">
                                                    {{ $report->created_at->format('d M Y') }}
                                                </div>

                                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                                    {{ $report->created_at->format('H:i') }}
                                                </div>

                                            </td>


                                            {{-- Aksi --}}
                                            <td class="px-4 py-4 text-center">

                                                <a href="{{ route('reports.show', $report) }}"
                                                    class="inline-flex items-center
                                                    px-4 py-2
                                                    bg-blue-600 hover:bg-blue-700
                                                    text-white font-medium
                                                    rounded-xl
                                                    transition">

                                                    Detail

                                                </a>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
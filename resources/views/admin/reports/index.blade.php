<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Semua Laporan
        </h2>
    </x-slot>


    {{-- Main Content --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Back to Dashboard --}}
            <div class="mb-6">

                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium transition">

                    ← Kembali ke Dashboard

                </a>

            </div>


            {{-- Filter --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl shadow-sm p-5 mb-6">

                <form method="GET" action="{{ route('admin.reports.index') }}">

                    <div class="flex flex-col sm:flex-row sm:items-end gap-4">

                        <div>

                            <label for="status"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">

                                Filter Status

                            </label>

                            <select id="status" name="status"
                                class="w-full sm:w-56
                                border border-slate-300 dark:border-slate-600
                                rounded-xl px-4 py-2.5
                                bg-white dark:bg-slate-900
                                text-slate-700 dark:text-slate-200
                                focus:border-blue-500 focus:ring-blue-500">

                                <option value="">Semua Status</option>

                                <option value="Menunggu"
                                    {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="Diproses"
                                    {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="Selesai"
                                    {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                        </div>


                        <div class="flex gap-3">

                            <button type="submit"
                                class="px-5 py-2.5
                                bg-blue-600 hover:bg-blue-700
                                text-white font-medium
                                rounded-xl
                                transition">

                                Terapkan

                            </button>

                            @if (request('status'))

                                <a href="{{ route('admin.reports.index') }}"
                                    class="px-5 py-2.5
                                    border border-slate-300 dark:border-slate-600
                                    text-slate-700 dark:text-slate-300
                                    hover:bg-slate-100 dark:hover:bg-slate-700
                                    font-medium rounded-xl
                                    transition">

                                    Reset

                                </a>

                            @endif

                        </div>

                    </div>

                </form>

            </div>


            {{-- Table --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-300 dark:border-slate-700
                rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-slate-50 dark:bg-slate-700/50">

                            <tr>

                                <th class="px-6 py-4 text-left text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Pelapor
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Lokasi
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Kategori
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Tanggal
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-semibold
                                    text-slate-700 dark:text-slate-200">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($reports as $report)

                                <tr
                                    class="border-t border-slate-200 dark:border-slate-700
                                    hover:bg-slate-50 dark:hover:bg-slate-700/30
                                    transition">

                                    {{-- Pelapor --}}
                                    <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                        {{ $report->user->name }}
                                    </td>


                                    {{-- Lokasi --}}
                                    <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                        {{ $report->location }}
                                    </td>


                                    {{-- Kategori --}}
                                    <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                        {{ $report->category }}
                                    </td>


                                    {{-- Status --}}
                                    <td class="px-6 py-4">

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

                                    </td>


                                    {{-- Tanggal --}}
                                    <td class="px-6 py-4">

                                        <div class="font-medium text-slate-800 dark:text-slate-200">
                                            {{ $report->created_at->format('d M Y') }}
                                        </div>

                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                            {{ $report->created_at->format('H:i') }}
                                        </div>

                                    </td>


                                    {{-- Aksi --}}
                                    <td class="px-6 py-4 text-center">

                                        <a href="{{ route('admin.reports.show', $report) }}"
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


                            @empty

                                <tr>

                                    <td colspan="6" class="px-6 py-12 text-center">

                                        <p class="text-slate-500 dark:text-slate-400">
                                            Tidak ada laporan ditemukan.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">

                    {{ $reports->links() }}

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
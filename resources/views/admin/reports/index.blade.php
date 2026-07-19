<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Semua Laporan
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">

        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition">

            ← Kembali ke Dashboard

        </a>

    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}"
        class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6 mb-6 flex items-center justify-between">

        <div class="flex items-center gap-3">

            <label class="font-medium text-gray-700 dark:text-gray-200">
                Status
            </label>

            <select name="status"
                class="border rounded-lg px-3 py-2 bg-white dark:bg-gray-900 dark:text-white dark:border-gray-700">

                <option value="">Semua</option>

                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

            </select>

            <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">

                Terapkan

            </button>

        </div>

    </form>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-xl overflow-hidden">

                <table class="min-w-full">

                    <thead class="bg-gray-100 dark:bg-gray-700">

                        <tr>

                            <th class="px-6 py-3 text-left text-gray-900 dark:text-gray-100">
                                Pelapor
                            </th>

                            <th class="px-6 py-3 text-left text-gray-900 dark:text-gray-100">
                                Lokasi
                            </th>

                            <th class="px-6 py-3 text-left text-gray-900 dark:text-gray-100">
                                Kategori
                            </th>

                            <th class="px-6 py-3 text-left text-gray-900 dark:text-gray-100">
                                Status
                            </th>

                            <th class="px-6 py-3 text-center text-gray-900 dark:text-gray-100">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reports as $report)
                            <tr class="border-t border-gray-200 dark:border-gray-700">

                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                    {{ $report->user->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                    {{ $report->location }}
                                </td>

                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                    {{ $report->category }}
                                </td>

                                <td class="px-6 py-4">

                                    <span
                                        class="px-3 py-1 rounded-full text-sm font-semibold

    @if ($report->status == 'Menunggu') bg-yellow-500 text-white

    @elseif($report->status == 'Diproses')
        bg-blue-600 text-white

    @else
        bg-green-600 text-white @endif
">
                                        {{ $report->status }}
                                    </span>

                                </td>

                                <td class="px-6 py-4 text-center">

                                    <a href="{{ route('admin.reports.show', $report) }}"
                                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="py-10 text-center">

                                    <div class="text-gray-400">

                                        <div class="text-5xl mb-3">
                                            📄
                                        </div>

                                        <p class="text-lg">
                                            Tidak ada laporan ditemukan.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">`
                    {{ $reports->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>

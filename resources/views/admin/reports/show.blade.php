<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Detail Laporan
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 mt-6">
        <a href="{{ route('admin.reports.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">

            ← Kembali ke Daftar Laporan
        </a>
    </div>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <div class="space-y-6">

                    <div>
                        <h3 class="text-sm text-gray-500 dark:text-gray-400">
                            Pelapor
                        </h3>

                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $report->user->name }}
                        </p>

                        <p class="text-gray-600 dark:text-gray-300">
                            {{ $report->user->email }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm text-gray-500 dark:text-gray-400">
                            Lokasi
                        </h3>

                        <p class="text-white">
                            {{ $report->location }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm text-gray-500 dark:text-gray-400">
                            Kategori
                        </h3>

                        <p class="text-white">
                            {{ $report->category }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm text-gray-500 dark:text-gray-400">
                            Deskripsi
                        </h3>

                        <p class="text-white whitespace-pre-line">
                            {{ $report->description }}
                        </p>
                    </div>

                    <div>

                        <h3 class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                            Foto
                        </h3>

                        <img src="{{ asset('storage/' . $report->photo) }}"
                            class="rounded-lg w-full max-w-lg border border-gray-700">

                    </div>

                    <div>

                        <h3 class="text-sm text-gray-500 dark:text-gray-400">
                            Status Saat Ini
                        </h3>

                        <span class="inline-block mt-2 px-4 py-2 rounded bg-yellow-500 text-white">
                            {{ $report->status }}
                        </span>

                    </div>

                    <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="mt-6">

                        @csrf
                        @method('PUT')

                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Ubah Status
                        </label>

                        <select name="status"
                            class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-900 dark:text-white dark:border-gray-700">

                            <option value="Menunggu" {{ $report->status == 'Menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="Diproses" {{ $report->status == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="Selesai" {{ $report->status == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        </select>

                        <button class="mt-4 px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                            Update Status
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>

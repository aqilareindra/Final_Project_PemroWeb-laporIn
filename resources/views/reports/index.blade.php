<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Laporan Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">

                <div class="p-6">

                    @if (session('success'))
                        <div
                            class="mb-4 rounded-md bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 p-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($reports->isEmpty())

                        <div class="text-center py-10">

                            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                                Belum ada laporan
                            </h3>

                            <p class="mt-2 text-gray-500 dark:text-gray-400">
                                Silakan buat laporan pertama Anda.
                            </p>

                            <a href="{{ route('reports.create') }}"
                                class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                                Buat Laporan
                            </a>

                        </div>
                    @else
                        <table class="w-full">

                            <thead>

                                <tr class="border-b dark:border-gray-700">

                                    <th class="text-left py-3">Lokasi</th>

                                    <th class="text-left">Kategori</th>

                                    <th class="text-left">Status</th>

                                    <th class="text-left">Tanggal</th>

                                    <th
                                        class="px-6 py-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">
                                        Aksi
                                    </th>

                                </tr>



                            </thead>

                            <tbody>

                                @foreach ($reports as $report)
                                    <tr class="border-b dark:border-gray-700">

                                        <td class="py-4">
                                            {{ $report->location }}
                                        </td>

                                        <td>
                                            {{ $report->category }}
                                        </td>

                                        <td>

                                            @if ($report->status == 'Menunggu')
                                                <span
                                                    class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                                    {{ $report->status }}
                                                </span>
                                            @elseif($report->status == 'Diproses')
                                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                                    {{ $report->status }}
                                                </span>
                                            @else
                                                <span
                                                    class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                                    {{ $report->status }}
                                                </span>
                                            @endif

                                        </td>

                                        <td>
                                            {{ $report->created_at->format('d M Y') }}
                                        </td>

                                        <td class="px-6 py-4">

                                            <a href="{{ route('reports.show', $report) }}"
                                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                                                Detail
                                            </a>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    @endif

                </div>

            </div>

        </div>
    </div>

</x-app-layout>

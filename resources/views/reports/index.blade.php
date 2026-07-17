<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Laporan Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">

                <div class="p-6">

                    @if($reports->isEmpty())

                        <p class="text-gray-500 dark:text-gray-400">
                            Belum ada laporan.
                        </p>

                    @else

                        <table class="min-w-full">

                            <thead>

                                <tr class="border-b dark:border-gray-700">

                                    <th class="text-left py-3">
                                        Lokasi
                                    </th>

                                    <th class="text-left">
                                        Kategori
                                    </th>

                                    <th class="text-left">
                                        Status
                                    </th>

                                    <th class="text-left">
                                        Tanggal
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($reports as $report)

                                    <tr class="border-b dark:border-gray-700">

                                        <td class="py-3">
                                            {{ $report->location }}
                                        </td>

                                        <td>
                                            {{ $report->category }}
                                        </td>

                                        <td>
                                            {{ $report->status }}
                                        </td>

                                        <td>
                                            {{ $report->created_at->format('d M Y') }}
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
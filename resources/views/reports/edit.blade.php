<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Edit Laporan
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <form
                    action="{{ route('reports.update', $report) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')

                    @include('reports.partials.form')

                    @if($report->photo)

                        <div class="mb-6">

                            <label class="block font-medium mb-2 text-gray-900 dark:text-gray-100">
                                Foto Saat Ini
                            </label>

                            <img
                                src="{{ asset('storage/' . $report->photo) }}"
                                class="w-64 rounded-lg shadow"
                                alt="Foto Laporan"
                            >

                        </div>

                    @endif

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded"
                        >
                            Update Laporan
                        </button>

                        <a
                            href="{{ route('reports.show', $report) }}"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
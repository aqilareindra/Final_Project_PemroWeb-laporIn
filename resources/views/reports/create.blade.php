<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Form Pelaporan Fasilitas
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-700 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                <form
                    action="{{ route('reports.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    @include('reports.partials.form')

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded"
                    >
                        Kirim Laporan
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
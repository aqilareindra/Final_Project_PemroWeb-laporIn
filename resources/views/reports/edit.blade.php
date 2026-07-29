<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Edit Laporan
        </h2>

    </x-slot>


    <div class="py-8">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Back Button --}}
            <div class="mb-6">

                <a href="{{ route('reports.show', $report) }}"
                    class="inline-flex items-center
                    text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium
                    transition">

                    ← Kembali ke Detail Laporan

                </a>

            </div>


            {{-- Main Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl
                shadow-sm
                p-6 sm:p-8">


                {{-- Title --}}
                <div class="mb-8">

                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">
                        Edit Laporan
                    </h1>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Perbarui informasi laporan fasilitas yang telah Anda buat.
                    </p>

                </div>


                {{-- Form --}}
                <form action="{{ route('reports.update', $report) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    {{-- Form Fields --}}
                    @include('reports.partials.form')


                    {{-- Action Buttons --}}
                    <div
                        class="mt-8 pt-6
                        border-t border-slate-200 dark:border-slate-700
                        flex flex-col sm:flex-row
                        gap-3">


                        {{-- Cancel --}}
                        <a href="{{ route('reports.show', $report) }}"
                            class="inline-flex items-center justify-center
                            px-5 py-2.5
                            bg-slate-100 hover:bg-slate-200
                            dark:bg-slate-700 dark:hover:bg-slate-600
                            text-slate-700 dark:text-slate-200
                            font-medium
                            rounded-xl
                            transition">

                            Batal

                        </a>


                        {{-- Submit --}}
                        <button type="submit"
                            class="inline-flex items-center justify-center
                            px-5 py-2.5
                            bg-blue-600 hover:bg-blue-700
                            text-white font-medium
                            rounded-xl
                            transition">

                            Perbarui Laporan

                        </button>


                    </div>

                </form>


            </div>

        </div>

    </div>

</x-app-layout>
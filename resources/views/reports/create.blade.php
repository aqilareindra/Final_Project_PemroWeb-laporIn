<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Form Pelaporan Fasilitas
        </h2>

    </x-slot>


    <div class="py-8">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Back Button --}}
            <div class="mb-6">

                <a href="{{ route('reports.index') }}"
                    class="inline-flex items-center
                    text-blue-600 dark:text-blue-400
                    hover:text-blue-700 dark:hover:text-blue-300
                    font-medium
                    transition">

                    ← Kembali ke Laporan Saya

                </a>

            </div>


            {{-- Form Card --}}
            <div
                class="bg-white dark:bg-slate-800
                border border-slate-200 dark:border-slate-700
                rounded-2xl
                shadow-sm
                p-6 sm:p-8">


                {{-- Page Introduction --}}
                <div class="mb-8">

                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">
                        Buat Laporan Baru
                    </h1>

                    <p class="mt-2 text-slate-600 dark:text-slate-300">
                        Isi informasi berikut untuk melaporkan masalah fasilitas kampus.
                    </p>

                </div>


                {{-- Success Notification --}}
                @if (session('success'))

                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 3000)"
                        x-show="show"
                        x-transition
                        class="mb-6
                        rounded-xl
                        bg-green-50 dark:bg-green-900/20
                        border border-green-200 dark:border-green-800
                        text-green-700 dark:text-green-300
                        px-4 py-3">

                        {{ session('success') }}

                    </div>

                @endif


                {{-- Form --}}
                <form
                    action="{{ route('reports.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @include('reports.partials.form')


                    {{-- Actions --}}
                    <div
                        class="flex flex-col-reverse sm:flex-row
                        sm:justify-end
                        gap-3
                        pt-6
                        border-t border-slate-200 dark:border-slate-700">

                        <a href="{{ route('reports.index') }}"
                            class="inline-flex items-center justify-center
                            px-6 py-3
                            border border-slate-300 dark:border-slate-600
                            text-slate-700 dark:text-slate-200
                            hover:bg-slate-100 dark:hover:bg-slate-700
                            font-medium
                            rounded-xl
                            transition">

                            Batal

                        </a>


                        <button type="submit"
                            class="inline-flex items-center justify-center
                            px-6 py-3
                            bg-blue-600 hover:bg-blue-700
                            text-white font-medium
                            rounded-xl
                            shadow-sm
                            transition">

                            Kirim Laporan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
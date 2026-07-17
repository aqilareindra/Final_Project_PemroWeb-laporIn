<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Form Pelaporan Fasilitas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if(session('success'))
                        <div class="mb-6 rounded-lg border border-green-300 bg-green-100 px-4 py-3 text-green-700 dark:border-green-700 dark:bg-green-900 dark:text-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="/lapor" method="POST" enctype="multipart/form-data">

                        @csrf

                        {{-- Lokasi --}}
                        <div class="mb-5">
                            <label for="location" class="block text-sm font-medium mb-2">
                                Lokasi
                            </label>

                            <x-text-input
                                id="location"
                                class="block w-full"
                                type="text"
                                name="location"
                                :value="old('location')"
                                placeholder="Contoh: Gedung A Lantai 2"
                                autofocus
                            />

                            <x-input-error
                                :messages="$errors->get('location')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-5">
                            <label for="category" class="block text-sm font-medium mb-2">
                                Kategori
                            </label>

                            <select
                                id="category"
                                name="category"
                                class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                            >
                                <option value="">-- Pilih Kategori --</option>

                                <option value="Fasilitas Kelas"
                                    {{ old('category') == 'Fasilitas Kelas' ? 'selected' : '' }}>
                                    Fasilitas Kelas
                                </option>

                                <option value="Kelistrikan"
                                    {{ old('category') == 'Kelistrikan' ? 'selected' : '' }}>
                                    Kelistrikan
                                </option>

                                <option value="Masjid"
                                    {{ old('category') == 'Masjid' ? 'selected' : '' }}>
                                    Masjid
                                </option>

                                <option value="Lainnya"
                                    {{ old('category') == 'Lainnya' ? 'selected' : '' }}>
                                    Lainnya
                                </option>
                            </select>

                            <x-input-error
                                :messages="$errors->get('category')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-5">
                            <label for="description" class="block text-sm font-medium mb-2">
                                Deskripsi Kerusakan
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                placeholder="Jelaskan kerusakan fasilitas secara detail..."
                                class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                            >{{ old('description') }}</textarea>

                            <x-input-error
                                :messages="$errors->get('description')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Upload Foto --}}
                        <div class="mb-8">
                            <label for="photo" class="block text-sm font-medium mb-2">
                                Upload Foto
                            </label>

                            <input
                                id="photo"
                                type="file"
                                name="photo"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-300 dark:border-gray-600 dark:bg-gray-900 focus:outline-none"
                            >

                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Format: JPG, JPEG, PNG (maksimal 2 MB)
                            </p>

                            <x-input-error
                                :messages="$errors->get('photo')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>
                                Kirim Laporan
                            </x-primary-button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
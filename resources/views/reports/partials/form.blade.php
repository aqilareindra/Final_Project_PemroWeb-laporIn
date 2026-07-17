<div class="mb-4">
    <label class="block font-medium mb-1 text-gray-900 dark:text-gray-100">
        Lokasi
    </label>

    <input
        type="text"
        name="location"
        class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-900 dark:text-white dark:border-gray-700"
        value="{{ old('location', $report->location ?? '') }}"
    >

    @error('location')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4">
    <label class="block font-medium mb-1 text-gray-900 dark:text-gray-100">
        Kategori
    </label>

    <select
        name="category"
        class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-900 dark:text-white dark:border-gray-700"
    >

        <option value="">-- Pilih Kategori --</option>

        <option value="Fasilitas Kelas"
            {{ old('category', $report->category ?? '') == 'Fasilitas Kelas' ? 'selected' : '' }}>
            Fasilitas Kelas
        </option>

        <option value="Kelistrikan"
            {{ old('category', $report->category ?? '') == 'Kelistrikan' ? 'selected' : '' }}>
            Kelistrikan
        </option>

        <option value="Masjid"
            {{ old('category', $report->category ?? '') == 'Masjid' ? 'selected' : '' }}>
            Masjid
        </option>

        <option value="Lainnya"
            {{ old('category', $report->category ?? '') == 'Lainnya' ? 'selected' : '' }}>
            Lainnya
        </option>

    </select>

    @error('category')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4">

    <label class="block font-medium mb-1 text-gray-900 dark:text-gray-100">
        Deskripsi
    </label>

    <textarea
        name="description"
        rows="5"
        class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-900 dark:text-white dark:border-gray-700"
    >{{ old('description', $report->description ?? '') }}</textarea>

    @error('description')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror

</div>

<div class="mb-6">

    <label class="block font-medium mb-1 text-gray-900 dark:text-gray-100">
        Foto
    </label>

    <input
        type="file"
        name="photo"
        class="w-full text-gray-900 dark:text-gray-100"
    >

    @error('photo')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror

</div>
{{-- Lokasi --}}
<div class="mb-6">

    <label for="location"
        class="block text-sm font-semibold text-slate-800 dark:text-slate-100 mb-2">
        Lokasi
    </label>

    <input
        id="location"
        type="text"
        name="location"
        value="{{ old('location', $report->location ?? '') }}"
        placeholder="Masukkan lokasi fasilitas"
        class="w-full
        border border-slate-300 dark:border-slate-600
        rounded-xl
        px-4 py-3
        bg-white dark:bg-slate-900
        text-slate-800 dark:text-slate-100
        placeholder-slate-400 dark:placeholder-slate-500
        focus:border-blue-500 focus:ring-blue-500
        transition"
    >

    @error('location')
        <p class="text-red-600 dark:text-red-400 text-sm mt-2">
            {{ $message }}
        </p>
    @enderror

</div>


{{-- Kategori --}}
<div class="mb-6">

    <label for="category"
        class="block text-sm font-semibold text-slate-800 dark:text-slate-100 mb-2">
        Kategori
    </label>

    <select
        id="category"
        name="category"
        class="w-full
        border border-slate-300 dark:border-slate-600
        rounded-xl
        px-4 py-3
        bg-white dark:bg-slate-900
        text-slate-800 dark:text-slate-100
        focus:border-blue-500 focus:ring-blue-500
        transition"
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
        <p class="text-red-600 dark:text-red-400 text-sm mt-2">
            {{ $message }}
        </p>
    @enderror

</div>


{{-- Deskripsi --}}
<div class="mb-6">

    <label for="description"
        class="block text-sm font-semibold text-slate-800 dark:text-slate-100 mb-2">
        Deskripsi
    </label>

    <textarea
        id="description"
        name="description"
        rows="6"
        placeholder="Jelaskan masalah fasilitas yang ingin dilaporkan..."
        class="w-full
        border border-slate-300 dark:border-slate-600
        rounded-xl
        px-4 py-3
        bg-white dark:bg-slate-900
        text-slate-800 dark:text-slate-100
        placeholder-slate-400 dark:placeholder-slate-500
        focus:border-blue-500 focus:ring-blue-500
        transition
        resize-none"
    >{{ old('description', $report->description ?? '') }}</textarea>

    @error('description')
        <p class="text-red-600 dark:text-red-400 text-sm mt-2">
            {{ $message }}
        </p>
    @enderror

</div>


{{-- Foto --}}
<div class="mb-8">

    <label for="photo"
        class="block text-sm font-semibold text-slate-800 dark:text-slate-100 mb-2">
        Foto
    </label>

    <input
        id="photo"
        type="file"
        name="photo"
        class="w-full
        border border-slate-300 dark:border-slate-600
        rounded-xl
        px-4 py-3
        bg-white dark:bg-slate-900
        text-slate-700 dark:text-slate-200
        file:mr-4
        file:py-2
        file:px-4
        file:rounded-lg
        file:border-0
        file:bg-blue-600
        file:text-white
        file:font-medium
        hover:file:bg-blue-700
        transition"
    >

    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
        Upload foto yang menunjukkan kondisi fasilitas yang dilaporkan.
    </p>

    @error('photo')
        <p class="text-red-600 dark:text-red-400 text-sm mt-2">
            {{ $message }}
        </p>
    @enderror

</div>
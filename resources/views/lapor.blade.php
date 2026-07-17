<!DOCTYPE html>
<html>

<head>
    <title>Form Laporan</title>
</head>

<body>

    @if(session('success'))
        <div style="color:green">
            {{ session('success') }}
        </div>
    @endif

    <h1>Form Pelaporan Fasilitas Kampus</h1>

    <form action="/lapor" method="POST" enctype="multipart/form-data">

        @csrf

        <div>
            <label>Lokasi</label><br>
            <input type="text" name="location">

            @error('location')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Kategori</label><br>

            <select name="category">
                <option value="">-- Pilih Kategori --</option>
                <option value="Fasilitas Kelas">Fasilitas Kelas</option>
                <option value="Kelistrikan">Kelistrikan</option>
                <option value="Masjid">Masjid</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            @error('category')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="description"></textarea>

            @error('description')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Foto</label><br>
            <input type="file" name="photo">

            @error('photo')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Kirim Laporan
        </button>

    </form>

</body>

</html>
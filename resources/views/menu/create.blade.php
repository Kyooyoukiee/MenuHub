<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
</head>

<body>
    <h1>Tambah Menu</h1>

    <a href="{{ route('menu.index') }}">Kembali</a>
    <br><br>

    @if ($errors->any())
        <p style="color: red;">Data belum tersimpan, cek isian yang merah</p>
    @endif

    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Menu</label><br>
        <input type="text" name="nama" value="{{ old('nama') }}">
        @error('nama')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" value="{{ old('harga') }}">
        @error('harga')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Deskripsi</label><br>
        <input type="text" name="deskripsi" value="{{ old('deskripsi') }}">
        @error('deskripsi')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Gambar (Boleh dikosongkan)</label><br>
        <input type="file" name="gambar" accept="image/*">
        @error('gambar')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>

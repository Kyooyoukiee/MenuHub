<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
</head>

<body>
    <h1>Edit Menu</h1>

    <a href="{{ route('menu.index') }}">Kembali</a>
    <br><br>

    @if ($errors->any())
        <p style="color: red;">Data belum tersimpan, cek isian yang merah</p>
    @endif

    <form action="{{ route('menu.update', $dataMenu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Menu</label><br>
        <input type="text" name="nama" value="{{ old('nama', $dataMenu->nama) }}">
        @error('nama')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" value="{{ old('harga', $dataMenu->harga) }}">
        @error('harga')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Deskripsi</label><br>
        <input type="text" name="deskripsi" value="{{ old('deskripsi', $dataMenu->deskripsi) }}">
        @error('deskripsi')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Gambar (Boleh dikosongkan)</label><br>
        @if ($dataMenu->gambar)
            <img src="{{ asset($dataMenu->gambar) }}" width="150px"><br>
        @else
            <img src="{{ asset('menukosong.png') }}" width="150px"><br>
        @endif
        <input type="file" name="gambar" accept="image/*">
        @error('gambar')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Restoran</title>
</head>
<body>
    <h1>Daftar Menu Restoran</h1>

    @if (session('sukses'))
        <p style="color: green;">{{ session('sukses') }}</p>
    @endif

    <a href="{{ route('menu.create') }}">Tambah Menu Baru</a>
    <br><br>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        @forelse ($daftarMenu as $dataMenu)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($dataMenu->gambar)
                        <img src="{{ asset($dataMenu->gambar) }}" width="125px">
                    @else
                        <img src="{{ asset('Menu Kosong.png') }}" width="125px">
                    @endif
                </td>
                <td>{{ $dataMenu->nama }}</td>
                <td>{{ $dataMenu->deskripsi }}</td>
                <td>Rp {{ number_format($dataMenu->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('menu.edit', $dataMenu->id) }}">Edit</a>

                    <form action="{{ route('menu.destroy', $dataMenu->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Menu belum ada</td>
            </tr>
        @endforelse
    </table>
</body>
</html>

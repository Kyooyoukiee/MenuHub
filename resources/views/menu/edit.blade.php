@extends('menu.layout')

@section('title', 'Edit Menu')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('menu.index') }}"
            class="inline-flex min-h-11 items-center rounded-md text-sm font-medium text-stone-600 underline decoration-stone-300 underline-offset-4 hover:text-stone-950 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-800">Kembali
            ke daftar menu</a>
        <div class="mt-5">
            <p class="text-sm font-medium text-emerald-900">Menu / Perubahan</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950">Edit menu</h1>
            <p class="mt-2 text-sm leading-6 text-stone-600">Perbarui detail untuk <span
                    class="font-semibold text-stone-800">{{ $dataMenu->nama }}</span>.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-6 rounded-md border border-rose-800/30 bg-rose-50 px-4 py-3 text-sm text-rose-950">
                Ada isian yang perlu diperiksa. Pesan kesalahan ada di bawah kolom terkait.</div>
        @endif

        <form action="{{ route('menu.update', $dataMenu->id) }}" method="POST" enctype="multipart/form-data"
            class="mt-7 space-y-5 rounded-lg border border-stone-200 bg-white p-5 sm:p-7" novalidate>
            @csrf
            @method('PUT')
            <div>
                <label for="nama" class="block text-sm font-semibold text-stone-800">Nama menu <span
                        class="text-rose-800">*</span></label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', $dataMenu->nama) }}" required
                    autocomplete="off" @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
                    class="mt-2 min-h-11 w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-base text-stone-950 focus:border-emerald-800 focus:outline-2 focus:outline-emerald-800/30">
                @error('nama')
                    <p id="nama-error" class="mt-2 text-sm font-medium text-rose-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga" class="block text-sm font-semibold text-stone-800">Harga <span
                        class="text-rose-800">*</span></label>
                <div
                    class="mt-2 flex min-h-11 items-center rounded-md border border-stone-300 focus-within:border-emerald-800 focus-within:outline-2 focus-within:outline-emerald-800/30">
                    <span class="px-3 text-sm font-medium text-stone-600" aria-hidden="true">Rp</span>
                    <input id="harga" name="harga" type="number" min="0" step="1"
                        value="{{ old('harga', $dataMenu->harga) }}" required inputmode="numeric"
                        @error('harga') aria-invalid="true" aria-describedby="harga-error" @enderror
                        class="min-h-11 w-full rounded-r-md border-0 bg-white px-3 py-2 text-base text-stone-950 focus:outline-none">
                </div>
                @error('harga')
                    <p id="harga-error" class="mt-2 text-sm font-medium text-rose-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-stone-800">Deskripsi <span
                        class="font-normal text-stone-600">(opsional)</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror
                    class="mt-2 w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-base leading-6 text-stone-950 focus:border-emerald-800 focus:outline-2 focus:outline-emerald-800/30">{{ old('deskripsi', $dataMenu->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p id="deskripsi-error" class="mt-2 text-sm font-medium text-rose-800">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <p class="block text-sm font-semibold text-stone-800">Foto menu <span
                        class="font-normal text-stone-600">(opsional)</span></p>
                <div class="mt-2 flex flex-col gap-4 rounded-md bg-stone-50 p-3 sm:flex-row sm:items-center">
                    @if ($dataMenu->gambar)
                        <img src="{{ asset($dataMenu->gambar) }}" alt="Foto {{ $dataMenu->nama }}"
                            class="aspect-[4/3] w-full rounded-md bg-stone-200 object-contain sm:w-36">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="Belum ada foto untuk menu {{ $dataMenu->nama }}"
                            class="aspect-[4/3] w-full rounded-md bg-stone-200 object-contain sm:w-36">
                    @endif
                    <div class="min-w-0 flex-1">
                        <label for="gambar" class="block text-sm font-medium text-stone-800">Pilih foto pengganti</label>
                        <input id="gambar" name="gambar" type="file" accept="image/png,image/jpeg"
                            @error('gambar') aria-invalid="true" aria-describedby="gambar-help gambar-error" @enderror
                            class="mt-2 block min-h-11 w-full rounded-md border border-stone-300 bg-white text-sm text-stone-700 file:mr-3 file:min-h-11 file:border-0 file:bg-stone-100 file:px-3 file:font-semibold file:text-stone-800 hover:file:bg-stone-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">
                        <p id="gambar-help" class="mt-2 text-sm text-stone-600">Kosongkan jika foto tidak ingin diubah. PNG
                            atau JPG, maksimal 2 MB.</p>
                        @error('gambar')
                            <p id="gambar-error" class="mt-2 text-sm font-medium text-rose-800">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('menu.index') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-md px-4 text-sm font-semibold text-stone-700 hover:bg-stone-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">Batal</a>
                <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-md bg-emerald-900 px-5 text-sm font-semibold text-white transition-colors hover:bg-emerald-800 active:bg-emerald-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">Simpan
                    perubahan</button>
            </div>
        </form>
    </div>
@endsection

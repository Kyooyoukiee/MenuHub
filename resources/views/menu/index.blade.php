@extends('menu.layout')

@section('title', 'Daftar Menu')

@section('content')
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-emerald-900">Ruang kerja / Menu</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">Daftar menu</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-stone-600 sm:text-base">Kelola nama, harga, deskripsi, dan foto
                hidangan di sini.</p>
        </div>
    </div>

    @if (session('sukses'))
        <div role="status"
            class="mt-6 rounded-md border border-emerald-800/30 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-950">
            {{ session('sukses') }}
        </div>
    @endif

    <section aria-label="Menu tersimpan" class="mt-8 sm:mt-10">
        @if ($daftarMenu->isNotEmpty())
            <div class="mb-4 flex items-center justify-between border-b border-stone-300 pb-3">
                <h2 class="text-sm font-semibold text-stone-800">Semua hidangan</h2>
                <p class="text-sm text-stone-600"><span
                        class="font-semibold text-stone-900">{{ $daftarMenu->count() }}</span> menu tersimpan</p>
            </div>

            <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($daftarMenu as $dataMenu)
                    <li class="min-w-0 overflow-hidden rounded-lg border border-stone-200 bg-white">
                        <div class="bg-stone-100">
                            @if ($dataMenu->gambar)
                                <img src="{{ asset($dataMenu->gambar) }}" alt="Foto {{ $dataMenu->nama }}"
                                    class="block h-auto w-full" loading="lazy">
                            @else
                                <img src="{{ asset('images/default.png') }}"
                                    alt="Belum ada foto untuk {{ $dataMenu->nama }}" class="block h-auto w-full"
                                    loading="lazy">
                            @endif
                        </div>
                        <div class="p-4 sm:p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="min-w-0 text-lg font-semibold leading-6 text-stone-950">{{ $dataMenu->nama }}
                                </h3>
                                <p class="shrink-0 text-sm font-semibold text-emerald-900">Rp
                                    {{ number_format($dataMenu->harga, 0, ',', '.') }}</p>
                            </div>
                            <p class="mt-2 min-h-6 text-sm leading-6 text-stone-600">
                                {{ $dataMenu->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                            <div class="mt-5 flex gap-2 border-t border-stone-100 pt-4">
                                <a href="{{ route('menu.edit', $dataMenu->id) }}"
                                    class="inline-flex min-h-11 flex-1 items-center justify-center rounded-md border border-stone-300 px-3 text-sm font-semibold text-stone-800 transition-colors hover:bg-stone-100 active:bg-stone-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">Edit
                                    menu</a>
                                <button type="button" data-delete-menu
                                    data-delete-url="{{ route('menu.destroy', $dataMenu->id) }}"
                                    data-menu-name="{{ $dataMenu->nama }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-semibold text-rose-800 transition-colors hover:bg-rose-50 active:bg-rose-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-800">Hapus</button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="rounded-lg border border-dashed border-stone-300 bg-white px-5 py-12 text-center sm:py-16">
                <p class="text-lg font-semibold text-stone-900">Belum ada menu</p>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-stone-600">Tambahkan hidangan pertama agar daftar
                    menu mulai terisi.</p>
                <a href="{{ route('menu.create') }}"
                    class="mt-5 inline-flex min-h-11 items-center justify-center rounded-md bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">Tambah
                    menu pertama</a>
            </div>
        @endif
    </section>

    @if ($daftarMenu->isNotEmpty())
        <dialog id="delete-menu-dialog" aria-labelledby="delete-menu-title" aria-describedby="delete-menu-description"
            class="fixed left-1/2 top-1/2 m-0 w-[calc(100%-2rem)] max-w-md -translate-x-1/2 -translate-y-1/2 rounded-xl border border-stone-200 bg-white p-0 text-stone-900 shadow-2xl backdrop:bg-stone-950/50">
            <div class="p-5 sm:p-6">
                <p class="text-sm font-semibold text-rose-800">Konfirmasi hapus</p>
                <h2 id="delete-menu-title" class="mt-2 text-xl font-semibold tracking-tight text-stone-950">Hapus menu ini?</h2>
                <p id="delete-menu-description" class="mt-2 text-sm leading-6 text-stone-600">
                    Menu ini akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.
                </p>

                <form id="delete-menu-form" method="POST" class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    @csrf
                    @method('DELETE')
                    <button type="button" data-close-delete-dialog
                        class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-300 px-4 text-sm font-semibold text-stone-800 transition-colors hover:bg-stone-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800"
                        autofocus>Batal</button>
                    <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center rounded-md bg-rose-800 px-4 text-sm font-semibold text-white transition-colors hover:bg-rose-900 active:bg-rose-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-800">Ya, hapus menu</button>
                </form>
            </div>
        </dialog>
    @endif
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f5f2">
    <title>@yield('title', 'MenuHub') · MenuHub</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 font-sans text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('menu.index') }}" class="inline-flex min-h-11 items-center rounded-md text-lg font-semibold tracking-tight text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-800">
                MenuHub
            </a>
            <nav aria-label="Navigasi utama" class="flex items-center gap-1 sm:gap-2">
                <a href="{{ route('menu.index') }}" @class([
                    'inline-flex min-h-11 items-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800',
                    'bg-stone-100 text-stone-950' => request()->routeIs('menu.index'),
                    'text-stone-600 hover:bg-stone-100 hover:text-stone-950' => ! request()->routeIs('menu.index'),
                ])>Daftar menu</a>
                <a href="{{ route('menu.create') }}" @class([
                    'inline-flex min-h-11 items-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800',
                    'bg-stone-100 text-stone-950' => request()->routeIs('menu.create'),
                    'text-stone-600 hover:bg-stone-100 hover:text-stone-950' => ! request()->routeIs('menu.create'),
                ])>Tambah menu</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        @yield('content')
    </main>
</body>
</html>

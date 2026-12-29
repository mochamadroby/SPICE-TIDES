@props(['title' => 'SPICE TIDES'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Sorts+Mill+Goudy:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ocean font-body text-sand antialiased">
    <header class="sticky top-0 z-30 border-b border-white/10 bg-ocean" x-data="{ open: false }">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-bold tracking-widest text-brass">
                <img src="{{ asset('img/logo.png') }}" alt="" class="h-11 w-auto">SPICE TIDES
            </a>
            <button type="button" class="btn btn-ghost lg:hidden" @click="open = !open" :aria-expanded="open">Menu</button>
            <div class="hidden w-full flex-col gap-3 py-2 text-base lg:flex lg:w-auto lg:flex-row lg:items-center lg:gap-6 lg:py-0" :class="open && '!flex'">
                @foreach (['beranda' => 'Beranda', 'tentang' => 'Tentang', 'cara-main' => 'Cara Main', 'peran' => 'Peran', 'kartu' => 'Kartu', 'peta' => 'Peta'] as $id => $label)
                    <a href="{{ route('home') }}#{{ $id }}" class="hover:text-brass" @click="open = false">{{ $label }}</a>
                @endforeach
                <a href="{{ route('download') }}" class="hover:text-brass">Aplikasi AR</a>
                <a href="{{ route('preorder') }}" class="text-brass lg:hidden">Pre-order</a>
            </div>
            <x-btn class="!hidden lg:!inline-flex" :href="route('preorder')">PRE-ORDER</x-btn>
        </nav>
    </header>
    <main>{{ $slot }}</main>
    <footer class="border-t-2 border-brass bg-ocean px-5 py-8">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 text-sm">
            <span class="flex items-center gap-2 font-display font-bold tracking-widest text-brass"><img src="{{ asset('img/logo.png') }}" alt="" class="h-10">SPICE TIDES</span>
            <span>Tugas Besar Multimedia · Telkom University · 2026</span>
            <span class="flex gap-4 text-brass underline">
                <a href="{{ route('home') }}#tentang">Tentang</a><a href="{{ route('home') }}#peran">Peran</a><a href="{{ route('preorder') }}">Kontak</a>
                <a href="{{ auth()->check() ? url('/admin/role-cards') : route('login') }}">Admin</a>
            </span>
        </div>
    </footer>
</body>
</html>

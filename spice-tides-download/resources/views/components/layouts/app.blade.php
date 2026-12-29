@props(['title' => 'SPICE TIDES'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ocean font-body text-sand antialiased">
    @php($links = ['tentang' => 'Tentang', 'cara-bermain' => 'Cara Bermain', 'kartu' => 'Kartu', 'pulau' => 'Pulau/Level', 'faq' => 'FAQ'])
    <header class="sticky top-0 z-30 border-b border-brass/30 bg-ocean/95 backdrop-blur" x-data="{ open: false }">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-3">
            <a href="{{ route('home') }}" class="font-display text-xl font-extrabold text-brass-300">SPICE TIDES</a>
            <button type="button" class="btn btn-ghost lg:hidden" @click="open = !open" :aria-expanded="open">Menu</button>
            <div class="hidden w-full flex-col gap-3 text-sm lg:flex lg:w-auto lg:flex-row lg:items-center lg:gap-6" :class="open && '!flex'">
                @foreach ($links as $id => $label)
                    <a href="{{ route('home') }}#{{ $id }}" class="hover:text-biolum" @click="open = false">{{ $label }}</a>
                @endforeach
                <x-btn href="{{ route('rules') }}">Guidebook</x-btn>
                <a href="{{ route('map') }}" class="hover:text-biolum">Peta</a>
                <a href="{{ route('ar') }}" class="hover:text-biolum">Model 3D</a>
                <a href="{{ route('download') }}" class="hover:text-biolum">Aplikasi AR</a>
                <x-btn variant="ghost" href="{{ auth()->check() ? url('/admin/role-cards') : route('login') }}">{{ auth()->check() ? 'Admin' : 'Masuk' }}</x-btn>
            </div>
        </nav>
    </header>
    <main>{{ $slot }}</main>
    <footer class="border-t border-brass/30 py-8 text-center text-sm text-sand-600">SPICE TIDES, board game edukasi rempah Nusantara.</footer>
</body>
</html>

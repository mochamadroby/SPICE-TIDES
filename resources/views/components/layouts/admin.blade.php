@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Admin SPICE TIDES</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Sorts+Mill+Goudy&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sand font-body text-ocean-700 antialiased">
<div class="min-h-screen md:flex">
    <aside class="flex flex-col gap-1 bg-ocean p-4 text-sand md:sticky md:top-0 md:h-screen md:w-64">
        <p class="mb-3 flex items-center gap-2 border-b border-sand/20 pb-3 font-display font-bold tracking-widest text-brass"><img src="{{ asset('img/logo.png') }}" alt="" class="h-11">ADMIN</p>
        @foreach (['dashboard' => 'Ringkasan', 'role-cards.index' => 'Kelola Peran', 'ship-cards.index' => 'Kelola Kartu Dek', 'obstacles.index' => 'Kelola Rintangan Dadu', 'islands.index' => 'Kelola Pulau', 'spice-cards.index' => 'Kelola Nilai Rempah', 'preorders' => 'Pesanan & Pesan', 'players' => 'Pemain, Skor & Galeri'] as $name => $label)
            <a href="{{ route('admin.'.$name) }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.'.str($name)->before('.').'*') ? 'bg-brass text-ocean' : 'hover:bg-ocean-700' }}">{{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="mt-auto border-t border-sand/20 pt-3">@csrf <button class="px-3 py-1">Keluar</button></form>
    </aside>
    <main class="flex-1 p-5 md:p-8">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="font-display text-3xl font-bold" style="font-variant: small-caps">{{ $title }}</h1>
            <a href="{{ route('home') }}" class="text-terra underline">Lihat web</a>
        </div>
        @if (session('ok'))<p role="status" class="mb-4 rounded-lg border border-brass bg-white p-3">{{ session('ok') }}</p>@endif
        @foreach ($errors->all() as $error)<p role="alert" class="mb-2 text-terra">{{ $error }}</p>@endforeach
        {{ $slot }}
    </main>
</div>
</body>
</html>

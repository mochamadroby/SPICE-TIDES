<x-layouts.app title="Galeri | SPICE TIDES">
@php
    $items = [['Kotak game', 'Kemasan'], ['Isi kotak', 'Kemasan'], ['Box insert', 'Kemasan'], ['Papan peta (desk mat)', 'Papan'], ['Ilustrasi peta', 'Papan'], ['Kartu bantuan', 'Komponen'], ['Pion saudagar', 'Komponen'], ['Miniatur kapal', 'Komponen'], ['Kompas Emas', 'Kartu'], ['Layar Cadangan', 'Kartu'], ['Nakhoda Tua', 'Kartu'], ['Rempah pala', 'Kartu']];
    $video = config('spice.video_url');
@endphp
<div class="light px-5 py-12"><div class="mx-auto max-w-5xl" x-data="{ filter: 'Semua' }">
    <p class="eyebrow text-center text-terra">Galeri</p>
    <h1 class="title text-center">Dari meja desain ke meja main</h1>
    <div class="mt-6 flex flex-wrap justify-center gap-2">
        @foreach (['Semua', 'Kemasan', 'Papan', 'Kartu', 'Komponen'] as $f)
            <button type="button" class="rounded-full border border-ocean-700 px-4 py-2 font-display text-sm font-bold" :class="filter === '{{ $f }}' && 'bg-ocean-700 text-brass'" @click="filter = '{{ $f }}'">{{ $f }}</button>
        @endforeach
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $i => [$name, $category])
            <figure class="overflow-hidden rounded-xl border border-brass bg-white/70 transition hover:-translate-y-1.5 hover:shadow-xl" x-show="filter === 'Semua' || filter === '{{ $category }}'">
                <img src="{{ asset('img/gallery/'.($i + 1).'.jpg') }}" alt="{{ $name }}" loading="lazy" class="aspect-[3/2] w-full object-cover">
                <figcaption class="flex justify-between p-3 text-base"><span>{{ $name }}</span><span class="text-sm text-terra">{{ $category }}</span></figcaption>
            </figure>
        @endforeach
    </div>
    <h2 class="mt-12 font-display text-2xl font-bold" style="font-variant: small-caps">Foto Playtest</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-3">
        @foreach ([1, 2, 3] as $n)
            @if (file_exists(public_path("img/playtest/{$n}.jpg")))
                <img src="{{ asset("img/playtest/{$n}.jpg") }}" alt="Foto playtest {{ $n }}" class="h-48 w-full rounded-xl object-cover">
            @else
                <div class="flex h-48 items-center justify-center rounded-xl border border-dashed border-brass bg-sand-600/30">Foto playtest {{ $n }}</div>
            @endif
        @endforeach
    </div>
    <div class="mt-6 grid items-center gap-5 rounded-xl bg-ocean-700 p-5 text-sand md:grid-cols-[3fr_2fr]">
        @if ($video)
            <iframe class="aspect-video w-full rounded-lg" src="{{ $video }}" title="Video demo aplikasi AR" allowfullscreen></iframe>
        @else
            <div class="flex aspect-video items-center justify-center rounded-lg border border-brass bg-ocean">Video demo aplikasi AR segera hadir</div>
        @endif
        <div><h2 class="font-display text-xl font-bold" style="font-variant: small-caps">Kartu peran yang hidup</h2><p class="my-3">Arahkan kamera ke kartu peran dan lihat tokohnya muncul di atas meja.</p><x-btn :href="route('download')">Unduh Aplikasi AR</x-btn></div>
    </div>
</div></div>
</x-layouts.app>

<x-layouts.app :title="$role->name.' | SPICE TIDES'">
@php
    $art = fn ($r) => $r->image_path ? asset('storage/'.$r->image_path) : asset('img/roles/'.str($r->name)->slug().'.jpg');
    $full = 'img/full/'.str($role->name)->slug().'.jpg';
    $big = ! $role->image_path && file_exists(public_path($full)) ? asset($full) : $art($role);
@endphp
<div class="light px-5 py-6"><div class="mx-auto max-w-5xl">
    <p class="text-sm"><a class="text-terra underline" href="{{ route('home') }}">Beranda</a> / <a class="text-terra underline" href="{{ route('home') }}#peran">Daftar Peran</a> / {{ $role->name }}</p>
    <div class="mt-8 grid items-start gap-10 md:grid-cols-[5fr_6fr]">
        <div><img data-parallax="-0.06" src="{{ $big }}" alt="{{ $role->name }}" class="w-full rounded-2xl border-2 border-brass bg-white object-contain shadow-xl"></div>
        <div>
            <p class="eyebrow text-terra">Peran {{ $number }} dari {{ $count }}</p>
            <h1 class="mt-2 font-display text-5xl font-bold" style="font-variant: small-caps">{{ $role->name }}</h1>
            @if ($role->description)<p class="mt-3 text-xl italic">“{{ $role->description }}”</p>@endif
            <p class="mt-4 flex flex-wrap gap-2 text-sm"><span class="rounded-full bg-ocean-700 px-3 py-1 text-brass">{{ $role->timing }}</span><span class="rounded-full border border-ocean-700 px-3 py-1">Sekali per permainan</span></p>
            <div class="mt-4 rounded-xl bg-ocean-700 p-5 text-sand"><p class="eyebrow text-brass">Kemampuan</p><p class="mt-2 text-xl">{{ $role->ability }}</p></div>
            @if ($role->tips)
                <h2 class="mt-5 font-display text-lg font-bold" style="font-variant: small-caps">Tips memakai peran ini</h2>
                <ul class="mt-2 list-disc space-y-1 pl-5">@foreach (preg_split('/\R/', trim($role->tips)) as $tip)<li>{{ $tip }}</li>@endforeach</ul>
            @endif
            <div class="mt-6 flex flex-wrap gap-3">
                <x-btn :href="route('download')">Lihat di AR</x-btn>
                <a class="btn border border-ocean-700" href="{{ route('home') }}#peran">Kembali ke Daftar Peran</a>
            </div>
            <p class="mt-3 text-sm">Cara melihat AR: buka aplikasi Spice Tides, arahkan kamera ke kartu peran, lalu tokoh akan muncul di atas kartu.</p>
        </div>
    </div>
    <div class="mt-10 flex justify-between border-y border-ocean-700/20 py-3 font-display font-bold text-terra">
        <a href="{{ route('role', str($previous->name)->slug()) }}">← {{ $previous->name }}</a>
        <a href="{{ route('role', str($next->name)->slug()) }}">{{ $next->name }} →</a>
    </div>
    <h2 class="mt-10 font-display text-2xl font-bold" style="font-variant: small-caps">Peran lainnya</h2>
    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
        @foreach ($others as $other)
            <a href="{{ route('role', str($other->name)->slug()) }}" class="overflow-hidden rounded-lg border border-brass bg-white text-center transition hover:-translate-y-1.5 hover:shadow-xl">
                <img src="{{ $art($other) }}" alt="" loading="lazy" class="h-32 w-full object-cover object-top">
                <span class="block border-t border-brass p-2 font-display text-xs font-bold">{{ $other->name }}</span>
            </a>
        @endforeach
    </div>
</div></div>
</x-layouts.app>

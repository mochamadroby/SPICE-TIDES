<x-layouts.app title="Download Aplikasi SPICE TIDES">
<div class="mx-auto max-w-3xl px-5 py-14">
    <h1 class="font-display text-4xl text-brass-300">Aplikasi SPICE TIDES AR</h1>
    <p class="mt-4 leading-relaxed">Pindai kartu peran dengan kamera ponsel dan lihat tokohnya muncul dalam 3D.</p>
    <div class="mt-6">
        @if ($url)
            <x-btn :href="$url">Download untuk Android</x-btn>
        @else
            <p class="rounded-lg border border-dashed border-sand-600/50 p-4">Aplikasi belum tersedia. Silakan cek lagi nanti.</p>
        @endif
    </div>
    <h2 class="mb-4 mt-12 font-display text-2xl text-brass-300">Cara memasang</h2>
    <ol class="list-decimal space-y-2 pl-5">
        <li>Unduh file aplikasi di ponsel Android.</li>
        <li>Buka file tersebut. Jika diminta, izinkan pemasangan untuk peramban yang dipakai, lalu matikan lagi izinnya setelah selesai.</li>
        <li>Buka SPICE TIDES, izinkan kamera, lalu arahkan ke kartu peran.</li>
    </ol>
</div>
</x-layouts.app>

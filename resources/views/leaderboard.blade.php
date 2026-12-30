<x-layouts.app title="Papan Peringkat | SPICE TIDES">
<div class="px-4 py-12" style="background: linear-gradient(rgb(12 30 42 / .86), rgb(12 30 42 / .94)), url('{{ asset('img/map.jpg') }}') center / cover" x-data="leaderboard" :aria-busy="busy">
    <div class="paper mx-auto w-full max-w-3xl self-start rounded-md p-6 sm:p-10">
        <div class="flex flex-wrap items-end justify-between gap-3 border-b-4 border-double border-ocean pb-4">
            <div><h1 class="font-display text-3xl font-bold sm:text-4xl">Buku Syahbandar</h1><p>Sepuluh saudagar terkaya dari Coba Main</p></div>
            <div class="flex gap-4">
                @foreach (['all' => 'Semua waktu', 'week' => 'Minggu ini'] as $key => $label)
                    <button type="button" class="border-b-2 pb-1" :class="period === '{{ $key }}' ? 'border-terra text-terra' : 'border-transparent'" :aria-pressed="period === '{{ $key }}'" @click="load('{{ $key }}')">{{ $label }}</button>
                @endforeach
            </div>
        </div>
        <div x-show="busy" class="mt-4 space-y-3" aria-label="Memuat peringkat">@for ($i = 0; $i < 5; $i++)<div class="shimmer h-10 !bg-sand-600/50"></div>@endfor</div>
        <p x-show="failed" x-cloak role="alert" class="py-6">Peringkat gagal dimuat.</p>
        <ol x-show="!busy && !failed" x-cloak>
            <template x-for="(row, i) in rows" :key="row.id">
                <li class="flex items-center gap-4 border-b border-ocean/20" :class="i === 0 ? 'py-6' : 'py-3'">
                    <span class="w-10 font-display text-2xl" :class="i < 3 && 'text-terra'" x-text="i + 1"></span>
                    <div class="flex-1"><p class="font-display font-bold" :class="i === 0 ? 'text-3xl' : (i < 3 ? 'text-xl' : 'text-lg')" x-text="row.player"></p><p class="text-sm" x-text="(row.role ?? 'Tanpa peran') + ' · ' + row.date"></p></div>
                    <p class="font-display font-bold" :class="i === 0 ? 'text-5xl text-terra' : 'text-2xl'" x-text="row.points"></p>
                </li>
            </template>
            <template x-for="n in Math.max(0, 5 - rows.length)" :key="'kosong' + n">
                <li class="flex gap-4 border-b border-ocean/20 py-4 opacity-50"><span class="w-10 font-display text-2xl" x-text="rows.length + n"></span><span x-text="n === 1 ? 'Baris ini menunggu namamu' : ''"></span></li>
            </template>
        </ol>
        <div class="mt-6 text-center"><x-btn :href="route('play')">Coba Main</x-btn></div>
    </div>
</div>
</x-layouts.app>

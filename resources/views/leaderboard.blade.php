<x-layouts.app title="Papan Peringkat | SPICE TIDES">
<div class="dark-band px-5 py-12" x-data="leaderboard" :aria-busy="busy"><div class="mx-auto max-w-3xl text-center">
    <p class="eyebrow text-brass">Papan Peringkat</p>
    <h1 class="title">Saudagar Paling Kaya</h1>
    <p class="mt-3">10 skor tertinggi dari mode Coba Main. Masuk untuk menyimpan skormu.</p>
    <div class="mt-5 flex justify-center gap-2">
        @foreach (['all' => 'Semua waktu', 'week' => 'Minggu ini'] as $key => $label)
            <button type="button" class="rounded-full border border-brass px-4 py-2 font-display text-sm font-bold" :class="period === '{{ $key }}' && 'bg-brass text-ocean'" @click="load('{{ $key }}')">{{ $label }}</button>
        @endforeach
    </div>
    <div x-show="busy" class="shimmer mt-8 h-72 !bg-ocean" aria-label="Memuat peringkat"></div>
    <p x-show="failed" x-cloak role="alert" class="mt-8">Peringkat gagal dimuat.</p>
    <div x-show="!busy && !failed" x-cloak>
        <p x-show="!rows.length" class="mt-10">Belum ada skor. Jadilah yang pertama.</p>
        <div class="mt-8 flex items-end justify-center gap-3">
            <template x-for="p in podium" :key="p.id">
                <div class="flex-1"><span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border-4 border-brass bg-sand font-display text-xl text-ocean" x-text="p.player[0]"></span><p x-text="p.player"></p><div class="mt-2 flex flex-col justify-center rounded-t-xl bg-brass text-ocean" :class="{ 'h-36': p.rank === 1, 'h-28': p.rank === 2, 'h-24': p.rank === 3 }"><b class="font-display text-3xl" x-text="p.rank"></b><span x-text="p.points + ' poin'"></span></div></div>
            </template>
        </div>
        <div x-show="rows.length" class="mt-8 overflow-x-auto rounded-xl border-2 border-brass bg-sand text-ocean-700">
            <table class="w-full text-left text-base">
                <tr class="bg-ocean font-display text-brass"><th class="p-3">#</th><th>Pemain</th><th>Peran</th><th>Skor</th><th>Tanggal</th></tr>
                <template x-for="(row, i) in rows" :key="row.id"><tr class="border-t border-ocean-700/10"><td class="p-3" x-text="i + 1"></td><td x-text="row.player"></td><td x-text="row.role ?? '-'"></td><td class="font-bold text-terra" x-text="row.points"></td><td x-text="row.date"></td></tr></template>
            </table>
        </div>
    </div>
    <x-btn class="mt-8" :href="route('play')">Coba Main Sekarang</x-btn>
</div></div>
</x-layouts.app>

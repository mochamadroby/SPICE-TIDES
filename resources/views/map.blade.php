<x-layouts.app title="Peta Pelayaran">
<div class="mx-auto max-w-6xl px-5 py-10" x-data="{ active: 0 }">
    <h1 class="mb-6 font-display text-3xl text-brass-300">Peta pelayaran</h1>
    <div class="relative h-96 rounded-2xl border border-brass/40 bg-ocean-700">
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <polyline fill="none" stroke="#D4AF37" stroke-width="2" stroke-dasharray="6 6" vector-effect="non-scaling-stroke" points="{{ $islands->map(fn ($i) => $i->map_x.','.$i->map_y)->implode(' ') }}" />
        </svg>
        @foreach ($islands as $k => $island)
            <button type="button" class="absolute h-10 w-10 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-brass font-bold transition hover:scale-110" :class="active === {{ $k }} ? 'bg-biolum text-ocean' : 'bg-terra'"
                    style="left: {{ $island->map_x }}%; top: {{ $island->map_y }}%" aria-label="{{ $island->name }}" @click="active = {{ $k }}">{{ $island->sequence }}</button>
        @endforeach
    </div>
    @foreach ($islands as $k => $island)
        <div class="mt-4" x-show="active === {{ $k }}" @if($k) x-cloak @endif>
            <x-card :title="$island->name" :tag="'Level '.$island->level">{{ $island->description }} Rempah: {{ $island->spiceCards->pluck('name')->implode(', ') ?: 'belum ada' }}.</x-card>
        </div>
    @endforeach
</div>
</x-layouts.app>

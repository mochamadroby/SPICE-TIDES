<x-layouts.app title="Coba Main | SPICE TIDES">
<div class="px-4 py-8" style="background: linear-gradient(rgb(12 30 42 / .86), rgb(12 30 42 / .94)), url('{{ asset('img/map.jpg') }}') center / cover" x-data="{ tab: 'main' }"><div class="mx-auto w-full max-w-6xl">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-sand/20">
        <h1 class="pb-3 font-display text-3xl font-bold">Coba Main</h1>
        <div class="flex gap-6 text-lg">
            @foreach (['main' => 'Berlayar', 'hitung' => 'Hitung skor', 'kuis' => 'Kuis peran'] as $key => $label)
                <button type="button" class="border-b-4 pb-3" :class="tab === '{{ $key }}' ? 'border-brass text-brass' : 'border-transparent'" :aria-pressed="tab === '{{ $key }}'" @click="tab = '{{ $key }}'">{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <div x-show="tab === 'main'" class="mt-6" x-data="voyage" :aria-busy="busy">
        <div x-show="busy" class="shimmer h-[28rem]" aria-label="Menyiapkan kapal"></div>
        <p x-show="failed" x-cloak role="alert">Data pulau gagal dimuat. Muat ulang halaman.</p>
        <div x-show="!busy && !failed" x-cloak class="grid gap-6 lg:grid-cols-[1fr_18rem]">
            <div>
                <div class="overflow-x-auto rounded-t-2xl">
                    <div class="relative h-72 min-w-[40rem] bg-cover bg-center" style="background-image: linear-gradient(rgb(21 44 58 / .35), rgb(21 44 58 / .55)), url('{{ asset('img/map.jpg') }}')">
                        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="6,62 18.5,38 31,62 43.5,38 56,62 68.5,38 81,62 94,38" fill="none" stroke="#F4EEE1" stroke-width="2" stroke-dasharray="7 7" vector-effect="non-scaling-stroke"/></svg>
                        <template x-for="(island, i) in islands" :key="island.id">
                            <div class="absolute w-24 -translate-x-1/2 text-center" :style="{ left: (6 + i * 12.57) + '%', top: (i % 2 ? 31 : 55) + '%' }">
                                <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full border-2 border-sand font-display font-bold transition" :class="i === at ? 'scale-125 bg-brass text-ocean' : 'bg-ocean'" x-text="i === at ? '⛵' : island.level"></span>
                                <span class="mt-2 inline-block rounded bg-ocean/90 px-2 text-sm" x-text="island.name"></span>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="paper rounded-b-2xl p-5" aria-live="polite">
                    <p class="text-xl" x-text="over ? log[0] : (rolled ? 'Rintangan sudah terlihat. Bertahan atau turun?' : 'Lempar dadu untuk berlayar ke pulau berikutnya.')"></p>
                    <div class="mt-4 flex min-h-[5rem] flex-wrap gap-3">
                        <template x-for="(v, i) in dice" :key="i"><div class="flex h-20 w-24 flex-col items-center justify-center rounded-xl border-b-4 border-sand-600 bg-white"><b class="font-display text-2xl" x-text="v"></b><span class="text-sm" x-text="label(v)"></span></div></template>
                    </div>
                    <button type="button" x-show="!rolled && !over" class="btn btn-gold mt-4 w-full !py-4 !text-lg" @click="roll()">Lempar Dadu</button>
                    <div x-show="rolled" class="mt-4 grid grid-cols-2 gap-3">
                        <button type="button" class="btn bg-ocean !py-4 text-sand" @click="decide(true)">Layar · lanjut</button>
                        <button type="button" class="btn border-2 border-terra !py-4 text-terra" @click="decide(false)">Jangkar · turun</button>
                    </div>
                    <div x-show="over" class="mt-4 flex flex-wrap items-end gap-3">
                        @auth
                            <form method="POST" action="{{ route('scores.store') }}" class="flex flex-wrap items-end gap-3">
                                @csrf
                                <input type="hidden" name="points" :value="players[0]?.score">
                                <label>Peranmu<select class="block rounded border-2 border-ocean bg-white p-2" name="role_card_id">@foreach ($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select></label>
                                <button class="btn btn-gold">Simpan skor</button>
                            </form>
                        @else
                            <a class="underline" href="{{ route('login') }}">Masuk untuk menyimpan skor</a>
                        @endauth
                        <button type="button" class="btn border-2 border-ocean" @click="reset()">Main lagi</button>
                    </div>
                </div>
            </div>
            <aside>
                <h2 class="font-display text-xl text-brass">Skor, target 8</h2>
                <template x-for="p in players" :key="p.name">
                    <div class="border-b border-sand/20 py-3"><p class="flex items-baseline justify-between text-lg"><span x-text="p.name"></span><b class="font-display text-3xl" x-text="p.score"></b></p><div class="mt-1 h-1 bg-sand/20"><div class="h-full bg-brass transition-all" :style="{ width: Math.min(100, p.score * 12.5) + '%' }"></div></div></div>
                </template>
                <h2 class="mt-6 font-display text-xl text-brass">Catatan</h2>
                <template x-for="(line, i) in log" :key="i"><p class="mt-2" :class="i && 'opacity-60'" x-text="line"></p></template>
            </aside>
        </div>
    </div>

    <div x-show="tab === 'hitung'" x-cloak class="paper mx-auto mt-8 max-w-2xl rounded-2xl p-8" x-data="calculator">
        <p class="text-lg">Isi jumlah kartu rempahmu. Bonus koleksi dihitung otomatis.</p>
        <template x-for="name in Object.keys(counts)" :key="name"><label class="flex items-center justify-between border-b border-ocean/20 py-2 text-lg"><span x-text="name"></span><input type="number" min="0" class="w-24 rounded border-2 border-ocean bg-white p-2 text-right" x-model="counts[name]"></label></template>
        <label class="flex items-center justify-between border-b-2 border-ocean py-2 text-lg">Total poin di kartu<input type="number" min="0" class="w-24 rounded border-2 border-ocean bg-white p-2 text-right" x-model="points"></label>
        <p class="mt-3 flex justify-between text-lg">Bonus<b x-text="'+' + bonus"></b></p>
        <p class="flex items-baseline justify-between font-display text-2xl">Total<b class="text-5xl text-terra" x-text="total"></b></p>
    </div>

    <div x-show="tab === 'kuis'" x-cloak class="paper mx-auto mt-8 max-w-2xl rounded-2xl p-8 text-center" x-data="quiz" aria-live="polite">
        <div x-show="step === -1"><h2 class="font-display text-3xl font-bold">Peran apa kamu?</h2><p class="my-4 text-lg">Lima pertanyaan, satu saudagar yang paling mirip denganmu.</p><x-btn @click="step = 0">Mulai kuis</x-btn></div>
        <template x-if="step >= 0 && step < questions.length">
            <div><p class="text-sm" x-text="'Pertanyaan ' + (step + 1) + ' dari ' + questions.length"></p><p class="my-4 text-2xl" x-text="questions[step][0]"></p><template x-for="[text, role] in questions[step][1]" :key="step + text"><button type="button" class="mb-3 block w-full rounded-lg border-2 border-ocean p-3 text-lg transition hover:bg-ocean hover:text-sand" @click="pick(role)" x-text="text"></button></template></div>
        </template>
        <div x-show="step === questions.length"><p class="my-4 font-display text-3xl" x-text="'Kamu ' + result + '!'"></p><a class="underline" :href="'/peran/' + (result ?? '').toLowerCase().replaceAll(' ', '-')">Lihat peranmu</a><button type="button" class="ml-4 underline" @click="step = -1; answers = []">Ulangi</button></div>
    </div>
</div></div>
</x-layouts.app>

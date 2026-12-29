<x-layouts.app title="Coba Main | SPICE TIDES">
<div class="dark-band px-5 py-12"><div class="mx-auto max-w-5xl">
    <p class="eyebrow text-center text-brass">Coba Main</p>
    <h1 class="title text-center">Berlayar melawan 3 bot</h1>
    <p class="mt-3 text-center">Lempar dadu, lalu pilih Layar untuk lanjut atau Jangkar untuk turun dan ambil rempah. Pertama mencapai 8 poin menang.</p>

    <div class="mt-8" x-data="voyage" :aria-busy="busy">
        <div x-show="busy" class="shimmer h-96" aria-label="Menyiapkan kapal"></div>
        <p x-show="failed" x-cloak role="alert">Data pulau gagal dimuat. Muat ulang halaman.</p>
        <div x-show="!busy && !failed" x-cloak class="grid gap-5 lg:grid-cols-[1fr_16rem]">
            <div class="rounded-2xl border-2 border-brass bg-sand p-5 text-ocean-700">
                <ol class="grid grid-cols-4 gap-2 text-center text-sm sm:grid-cols-8">
                    <template x-for="(island, i) in islands" :key="island.id">
                        <li><span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full border-2 border-ocean-700 font-display font-bold" :class="i === at && 'bg-ocean-700 text-sand'" x-text="i + 1"></span><span class="block" x-text="island.name"></span><span class="text-xs" x-text="island.level + ' dadu'"></span></li>
                    </template>
                </ol>
                <div class="mt-4 min-h-[11rem] rounded-xl bg-ocean-700 p-4 text-sand" aria-live="polite">
                    <p class="font-display font-bold" x-text="'Kapal di ' + (islands[at]?.name ?? '')"></p>
                    <div class="mt-6 flex flex-wrap gap-2"><template x-for="(v, i) in dice" :key="i"><span class="rounded-lg bg-sand px-3 py-2 text-ocean-700" x-text="v + ' · ' + label(v)"></span></template></div>
                    <p class="mt-6 text-sm" x-text="over ? log[0] : (rolled ? 'Pilih Layar atau Jangkar.' : 'Belum ada dadu dilempar.')"></p>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <button type="button" class="btn btn-gold disabled:opacity-40" :disabled="rolled || over" @click="roll()">Lempar Dadu</button>
                    <button type="button" class="btn bg-ocean-700 text-sand disabled:opacity-40" :disabled="!rolled" @click="decide(true)">Layar · Lanjut</button>
                    <button type="button" class="btn bg-terra text-sand disabled:opacity-40" :disabled="!rolled" @click="decide(false)">Jangkar · Turun</button>
                </div>
            </div>
            <div class="space-y-4">
                <div class="rounded-xl bg-ocean p-4">
                    <h2 class="font-display text-brass">Skor (target 8)</h2>
                    <template x-for="p in players" :key="p.name">
                        <div class="mt-2"><p class="flex justify-between"><span x-text="p.name"></span><b x-text="p.score"></b></p><div class="h-1.5 rounded bg-sand/20"><div class="h-full rounded bg-brass transition-all" :style="{ width: Math.min(100, p.score / 8 * 100) + '%' }"></div></div></div>
                    </template>
                </div>
                <div class="rounded-xl bg-ocean p-4">
                    <h2 class="font-display text-brass">Catatan pelayaran</h2>
                    <template x-for="(line, i) in log" :key="i"><p class="mt-2 text-sm" x-text="line"></p></template>
                    <button type="button" class="btn btn-ghost mt-3 w-full" @click="reset()">Main Lagi</button>
                </div>
                <div x-show="over" class="rounded-xl border border-brass p-4">
                    @auth
                        <form method="POST" action="{{ route('scores.store') }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="points" :value="players[0]?.score">
                            <label class="block text-sm">Peranmu<select class="field" name="role_card_id">@foreach ($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select></label>
                            <button class="btn btn-gold w-full">Simpan skor</button>
                        </form>
                    @else
                        <a class="underline" href="{{ route('login') }}">Masuk dulu</a> supaya skor berikutnya bisa disimpan.
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-[5fr_4fr]">
        <div class="rounded-2xl bg-sand p-5 text-ocean-700" x-data="calculator">
            <h2 class="font-display text-xl font-bold">Kalkulator Skor</h2>
            <p class="text-sm">Masukkan jumlah kartu rempah tiap jenis dan total poin di kartunya. Bonus dihitung otomatis.</p>
            <div class="mt-3 grid grid-cols-3 gap-2 text-sm sm:grid-cols-5">
                <template x-for="name in Object.keys(counts)" :key="name"><label><span x-text="name"></span><input type="number" min="0" class="w-full rounded border-2 border-ocean-700 p-2" x-model="counts[name]"></label></template>
            </div>
            <label class="mt-3 block text-sm">Poin kartu<input type="number" min="0" class="w-full rounded border-2 border-ocean-700 p-2" x-model="points"></label>
            <div class="mt-3 grid grid-cols-2 gap-2"><p class="rounded bg-white p-3">Bonus<b class="block text-2xl" x-text="'+' + bonus"></b></p><p class="rounded bg-ocean-700 p-3 text-sand">Total<b class="block text-2xl" x-text="total"></b></p></div>
        </div>
        <div class="flex gap-4 rounded-2xl bg-terra p-5" x-data="quiz">
            <img src="{{ asset('img/roles/mata-mata.jpg') }}" alt="" class="hidden h-44 w-28 rounded-lg border-2 border-brass object-cover sm:block">
            <div class="flex-1" aria-live="polite">
                <h2 class="font-display text-xl font-bold">Kuis: Peran apa kamu?</h2>
                <div x-show="step === -1"><p class="my-3">Jawab 5 pertanyaan dan temukan saudagar mana yang paling mirip denganmu.</p><x-btn @click="step = 0">Mulai Kuis</x-btn></div>
                <template x-if="step >= 0 && step < questions.length">
                    <div><p class="my-2" x-text="(step + 1) + '. ' + questions[step][0]"></p><template x-for="[text, role] in questions[step][1]" :key="step + text"><button type="button" class="btn btn-ghost mb-2 w-full" @click="pick(role)" x-text="text"></button></template></div>
                </template>
                <div x-show="step === questions.length" x-cloak><p class="my-3 text-2xl" x-text="'Kamu adalah ' + result + '!'"></p><a class="underline" :href="'/peran/' + (result ?? '').toLowerCase().replaceAll(' ', '-')">Lihat peran</a><button type="button" class="btn btn-ghost ml-3" @click="step = -1; answers = []">Ulangi</button></div>
            </div>
        </div>
    </div>
</div></div>
</x-layouts.app>

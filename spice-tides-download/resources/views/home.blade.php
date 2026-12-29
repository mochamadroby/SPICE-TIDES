<x-layouts.app title="SPICE TIDES | Board game AR rempah Nusantara">
    <div class="bg-[radial-gradient(circle_at_75%_30%,#16466b,#0A1F33_65%)]">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-14 lg:grid-cols-2">
            <div>
                <p class="inline-block rounded-full border border-brass/50 px-3 py-1 text-xs">Board game edukasi + AR</p>
                <h1 class="mt-4 font-display text-6xl font-extrabold leading-none text-sand sm:text-7xl">SPICE<br>TIDES</h1>
                <p class="mt-4 inline-block rounded-full bg-terra px-4 py-1.5 text-sm font-bold">Pelayaran Jalur Rempah</p>
                <p class="mt-5 max-w-md leading-relaxed">Berlayar melintasi {{ $islandCount }} pulau, kumpulkan <b>pala, cengkeh, lada, dan kayu manis</b>, lalu pindai kartu peran lewat aplikasi untuk melihat tokohnya dalam <b>Augmented Reality</b>.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn href="#cara-bermain">Lihat cara bermain</x-btn>
                    <x-btn variant="ghost" :href="route('download')">Download aplikasi</x-btn>
                </div>
                <dl class="mt-8 grid max-w-md grid-cols-4 gap-2">
                    @foreach ([['2–4', 'Pemain'], [$islandCount, 'Pulau'], ['3', 'Jenis kartu'], ['AR', 'Pindai kartu']] as [$value, $label])
                        <div class="flex flex-col-reverse rounded-lg border border-sand-600/25 bg-ocean-700/70 p-3">
                            <dt class="text-xs text-sand-600">{{ $label }}</dt>
                            <dd class="font-display text-2xl text-brass-300">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div id="aplikasi-ar" x-data="arStage(@js($spices))">
                <div class="relative flex h-96 items-center justify-center rounded-2xl border border-dashed border-brass/50 p-6">
                    @foreach (['left-3 top-3 border-l-4 border-t-4', 'right-3 top-3 border-r-4 border-t-4', 'bottom-3 left-3 border-b-4 border-l-4', 'bottom-3 right-3 border-b-4 border-r-4'] as $corner)
                        <span class="absolute h-7 w-7 border-biolum {{ $corner }}" aria-hidden="true"></span>
                    @endforeach

                    <x-skeleton class="w-56" x-show="busy" x-cloak />

                    <div x-show="!busy && spice" class="text-center" aria-live="polite">
                        <div class="relative mx-auto flex h-48 w-48 items-center justify-center rounded-full border-4 border-brass bg-sand text-ocean shadow-[0_0_50px_rgb(45_212_191/.4)]">
                            <span class="absolute inset-3 rounded-full border border-terra/40" aria-hidden="true"></span>
                            <span class="absolute top-1 h-0 w-0 border-x-8 border-b-[20px] border-x-transparent border-b-terra transition-all duration-500" style="transform-origin: 50% 88px" :style="{ rotate: index * 90 + 'deg' }" aria-hidden="true"></span>
                            <strong class="font-display text-2xl" x-text="spice?.name"></strong>
                        </div>
                        <p class="mx-auto mt-5 max-w-xs text-sm" x-text="spice?.fact"></p>
                    </div>
                    <p class="absolute -bottom-3 rounded-full bg-sand px-4 py-1 text-xs font-bold text-ocean">Pratinjau AR</p>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-2 sm:grid-cols-4">
                    <template x-for="(item, i) in spices" :key="item.name">
                        <button type="button" class="btn border border-sand-600/40" :class="i === index ? 'bg-brass text-ocean' : 'bg-ocean-700'" :aria-pressed="i === index" @click="select(i)" x-text="item.name"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <x-section id="tentang" title="Tentang permainan">
        <p class="max-w-2xl leading-relaxed">SPICE TIDES mengajak pemain mengenal rempah Nusantara dan jalur dagangnya lewat pelayaran dari Sunda Kelapa sampai Pulau Emas.</p>
    </x-section>

    <x-section id="cara-bermain" title="Cara bermain">
        <ol class="grid list-decimal gap-4 pl-5 md:grid-cols-3">
            <li>Pilih kartu peran, lalu letakkan kapal di Sunda Kelapa.</li>
            <li>Berlayar antar pulau dan kumpulkan kartu rempah.</li>
            <li>Tingkatkan kapal dan capai Pulau Emas dengan poin terbanyak.</li>
        </ol>
    </x-section>

    <x-section id="kartu" title="Kartu">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($spices as $spice)
                <x-card :title="$spice['name']" tag="Kartu rempah, {{ $spice['points'] }} poin">{{ $spice['fact'] }}</x-card>
            @endforeach
            @foreach ($ships as $ship)
                <x-card :title="$ship->name" tag="Kartu kapal">{{ $ship->effect }}</x-card>
            @endforeach
            @foreach ($roles as $role)
                <x-card :title="$role->name" tag="Kartu peran">{{ $role->ability }}</x-card>
            @endforeach
        </div>
    </x-section>

    <x-section id="pulau" title="Pulau dan level">
        <div x-data="islandList">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" x-show="busy">
                @for ($i = 0; $i < 8; $i++) <x-skeleton /> @endfor
            </div>
            <div x-show="failed" x-cloak role="alert">
                <p class="mb-3">Daftar pulau gagal dimuat. Periksa koneksi, lalu coba lagi.</p>
                <x-btn @click="load()">Coba lagi</x-btn>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" x-show="!busy && !failed" x-cloak>
                <template x-for="island in islands" :key="island.id">
                    <article class="lift">
                        <p class="text-xs font-bold text-biolum" x-text="'Level ' + island.level"></p>
                        <h3 class="font-display text-lg text-brass-300" x-text="island.name"></h3>
                        <p class="mt-2 text-sm" x-text="island.description"></p>
                    </article>
                </template>
            </div>
        </div>
    </x-section>

    <x-section id="faq" title="Pertanyaan umum">
        @foreach (['Berapa orang yang bisa bermain?' => '2 sampai 4 pemain.', 'Apakah perlu memasang aplikasi?' => 'Ya, untuk memindai kartu dengan AR. Unduh di halaman Aplikasi AR.', 'Bisakah melihat model 3D tanpa aplikasi?' => 'Bisa, lewat halaman Model 3D.'] as $q => $a)
            <details class="mb-2 rounded-lg border border-sand-600/25 p-4">
                <summary class="cursor-pointer font-bold">{{ $q }}</summary>
                <p class="mt-2 text-sm">{{ $a }}</p>
            </details>
        @endforeach
    </x-section>
</x-layouts.app>

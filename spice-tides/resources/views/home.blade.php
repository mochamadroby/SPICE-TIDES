<x-layouts.app title="SPICE TIDES | Arungi Jalur Rempah">
    <section id="beranda" class="relative isolate overflow-hidden px-5 pb-28 pt-12 text-center">
        <div data-parallax="0.45" class="absolute -inset-y-40 inset-x-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(rgb(21 44 58 / .55), rgb(21 44 58 / .8)), url('{{ asset('img/map.jpg') }}')"></div>
        <h1 data-parallax="0.2"><img src="{{ asset('img/logo.png') }}" alt="SPICE TIDES" class="mx-auto w-64 max-w-full drop-shadow-2xl sm:w-80"></h1>
        <p class="mt-4 text-2xl italic">Arungi Jalur Rempah, kumpulkan harta Nusantara</p>
        <p class="lead">Board game petualangan untuk 6–8 saudagar. Berlayar bersama dalam satu pinisi, tapi hanya satu yang pulang sebagai Saudagar Agung.</p>
        <ul class="mt-6 flex flex-wrap justify-center gap-3 text-sm">
            @foreach (['6–8 Pemain', '30–45 Menit', '13+ Usia'] as $pill)<li class="rounded-full border border-brass/70 px-4 py-1.5">{{ $pill }}</li>@endforeach
        </ul>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <x-btn href="#cara-main">Mulai Berlayar</x-btn>
            <x-btn variant="ghost" href="#peran">Lihat 8 Peran</x-btn>
        </div>
        <svg class="absolute inset-x-0 bottom-0 h-10 w-full fill-sand" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><path d="M0 6 Q15 2 32 5 T62 6 T100 4 V10 H0Z"/></svg>
    </section>

    <section id="tentang" class="light px-5 py-20">
        <div class="mx-auto grid max-w-5xl items-center gap-10 md:grid-cols-2">
            <img src="{{ asset('img/box.jpg') }}" alt="Kotak board game Spice Tides" data-parallax="-0.08" class="w-full rounded-xl shadow-2xl">
            <div>
                <p class="eyebrow text-terra">Tentang Permainan</p>
                <h2 class="title !mx-0">Satu kapal, delapan saudagar, satu pemenang.</h2>
                <p class="mt-4 leading-relaxed">Abad ke-16, rempah Nusantara lebih berharga dari emas. Kalian adalah saudagar yang menumpang satu kapal pinisi dari Sunda Kelapa menuju pulau-pulau rempah hingga Pulau Emas. Kapalnya milik bersama, tapi hartanya milik sendiri. Kapan kamu berani bertahan, dan kapan kamu memilih turun?</p>
                <dl class="mt-6 grid grid-cols-4 gap-2 text-center">
                    @foreach ([['8', 'Pulau'], ['8', 'Peran'], ['73', 'Kartu Dek'], ['50', 'Poin Menang']] as [$n, $label])
                        <div class="flex flex-col-reverse rounded-lg bg-ocean-700 p-3 text-sand"><dt class="text-xs">{{ $label }}</dt><dd class="font-display text-2xl text-brass">{{ $n }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section id="cara-main" class="band dark-band">
        <p class="eyebrow text-brass">Cara Main</p>
        <h2 class="title">Lima fase setiap perpindahan pulau</h2>
        <p class="lead">Nakhoda berganti tiap pulau. Kumpulkan rempah, raih bonus koleksi, dan jadilah yang pertama mencapai 50 poin.</p>
        <ol class="mx-auto mt-10 grid max-w-5xl gap-3 text-left sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([['Lempar Dadu', 'Nakhoda melempar dadu rintangan sesuai pulau tujuan.'], ['Bantu atau Sabotase', 'Dalam 10 detik, saudagar boleh menyodorkan kartu ke nakhoda.'], ['Layar atau Jangkar', 'Semua memilih diam-diam, lalu dibuka bersamaan.'], ['Turun ke Pelabuhan', 'Yang memilih Jangkar mengambil 1 kartu rempah pulau itu.'], ['Nakhoda Bertindak', 'Lawan semua rintangan, atau kapal karam bersama muatannya.']] as [$t, $d])
                <li class="rounded-xl border-t-4 border-brass bg-sand p-4 text-ocean-700 transition hover:-translate-y-1.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-ocean-700 font-display text-brass">{{ $loop->iteration }}</span>
                    <h3 class="mt-3 font-display font-bold" style="font-variant: small-caps">{{ $t }}</h3>
                    <p class="mt-2 text-base">{{ $d }}</p>
                </li>
            @endforeach
        </ol>
        <a href="{{ route('rules') }}" class="mt-8 inline-block font-display text-sm text-brass underline">Baca aturan lengkap →</a>
    </section>

    <section id="peran" class="band light">
        <p class="eyebrow text-terra">Daftar Peran</p>
        <h2 class="title">Siapa kamu di atas pinisi?</h2>
        <p class="lead">Setiap pemain mendapat satu peran rahasia dengan kemampuan khusus yang hanya bisa dipakai sekali per permainan.</p>
        <div class="mx-auto mt-10 grid max-w-5xl gap-4 text-left sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($roles as $role)
                <article class="relative overflow-hidden rounded-xl border border-brass bg-white/70 transition hover:-translate-y-1.5 hover:shadow-xl">
                    <img src="{{ $role->image_path ? asset('storage/'.$role->image_path) : asset('img/roles/'.str($role->name)->slug().'.jpg') }}" alt="{{ $role->name }}" loading="lazy" class="h-56 w-full bg-white object-cover object-top">
                    <div class="border-t border-brass p-4">
                        <h3 class="font-display font-bold" style="font-variant: small-caps"><a class="after:absolute after:inset-0" href="{{ route('role', str($role->name)->slug()) }}">{{ $role->name }}</a></h3>
                        <p class="mt-1 text-xs uppercase text-terra">{{ $role->timing }}</p>
                        <p class="mt-2 text-base">{{ $role->ability }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section id="kartu" class="band dark-band">
        <p class="eyebrow text-brass">Ensiklopedia Kartu</p>
        <h2 class="title">Perlengkapan melawan rintangan</h2>
        <p class="lead">Nakhoda harus membuka kartu yang tepat untuk setiap dadu rintangan. Tanpanya, kapal karam.</p>
        <div class="mx-auto mt-10 grid max-w-5xl grid-cols-2 gap-3 text-left lg:grid-cols-5">
            @foreach ($gear as $card)
                <article class="rounded-xl border-2 border-brass bg-sand p-2 text-ocean-700 transition hover:-translate-y-1.5">
                    <img src="{{ $card->image_path ? asset('storage/'.$card->image_path) : asset('img/cards/'.str($card->name)->slug().'.jpg') }}" alt="{{ $card->name }}" loading="lazy" class="aspect-[4/3] w-full rounded object-cover">
                    <h3 class="mt-2 flex justify-between gap-1 font-display text-sm font-bold" style="font-variant: small-caps">{{ $card->name }} <span class="text-terra">×{{ $card->quantity }}</span></h3>
                    <p class="text-sm">{{ $card->effect }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-2 text-sm">
            <span class="eyebrow mr-2 text-brass">Kartu Spesial</span>
            @foreach ($specials as $card)<span class="rounded-full border border-sand/40 px-4 py-1.5" title="{{ $card->effect }}">{{ $card->name }}</span>@endforeach
        </div>
    </section>

    <section id="peta" class="band light" x-data="islandMap" :aria-busy="busy">
        <p class="eyebrow text-terra">Peta Pelayaran</p>
        <h2 class="title">Semakin jauh, semakin berharga</h2>
        <p class="lead">Pilih pulau untuk melihat jumlah dadu rintangan dan nilai rempahnya.</p>
        <div x-show="busy" class="mx-auto mt-8 h-80 max-w-5xl shimmer" aria-label="Memuat peta"></div>
        <div x-show="failed" x-cloak role="alert" class="mt-8"><p class="mb-3">Data pulau gagal dimuat.</p><x-btn @click="load()">Coba lagi</x-btn></div>
        <div x-show="!busy && !failed" x-cloak>
            <div class="mt-8 flex flex-wrap justify-center gap-2">
                <template x-for="(item, i) in islands" :key="item.id">
                    <button type="button" class="rounded-md border border-ocean-700 px-3 py-2 font-display text-xs font-bold transition active:scale-95" :class="i === index && 'bg-ocean-700 text-brass'" :aria-pressed="i === index" @click="index = i" x-text="item.name"></button>
                </template>
            </div>
            <div class="mx-auto mt-6 grid max-w-5xl gap-4 text-left md:grid-cols-[5fr_4fr]">
                <img src="{{ asset('img/map.jpg') }}" alt="Peta delapan pulau" class="h-full w-full rounded-xl border-2 border-brass object-cover">
                <div class="flex min-h-[18rem] flex-col rounded-xl bg-ocean-700 p-5 text-sand" aria-live="polite">
                    <p class="eyebrow text-brass" x-text="`Pulau ke-${index + 1} dari ${islands.length}`"></p>
                    <h3 class="mt-2 font-display text-2xl font-bold" x-text="island?.name" style="font-variant: small-caps"></h3>
                    <p class="mt-3" x-text="island?.description"></p>
                    <p class="mt-3"><b class="mr-2 font-display text-2xl text-brass" x-text="island?.level"></b>dadu rintangan</p>
                    <dl class="mt-auto grid grid-cols-5 gap-2 pt-5 text-center">
                        <template x-for="spice in island?.spice_cards ?? []" :key="spice.id">
                            <div class="flex flex-col-reverse rounded-lg bg-sand p-2 text-ocean-700"><dt class="text-xs" x-text="spice.name"></dt><dd class="font-display text-xl font-bold text-terra" x-text="spice.points"></dd></div>
                        </template>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-terra px-5 py-16">
        <div class="mx-auto grid max-w-5xl items-center gap-10 md:grid-cols-2">
            <div>
                <p class="eyebrow text-brass-300">Bawa pulang petualangannya</p>
                <h2 class="title !mx-0">Berani berlayar sampai Pulau Emas?</h2>
                <p class="mt-4 leading-relaxed">Pesan kotak Spice Tides berisi papan peta, 185 kartu, dadu rintangan, miniatur pinisi, dan 8 pion saudagar. Pindai kartu peran dengan aplikasi AR untuk melihat tokohnya hidup.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn :href="route('preorder')">Pre-order Sekarang</x-btn>
                    <x-btn variant="ghost" :href="route('download')">Unduh Aplikasi AR</x-btn>
                </div>
            </div>
            <img src="{{ asset('img/box.jpg') }}" alt="Kotak Spice Tides" loading="lazy" data-parallax="-0.12" class="w-full rounded-xl shadow-2xl">
        </div>
    </section>
</x-layouts.app>

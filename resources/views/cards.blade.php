<x-layouts.app title="Ensiklopedia Kartu | SPICE TIDES">
@php
    $img = fn ($file) => asset('img/kartu/'.$file.'.jpg');
    // name => [kapan dipakai, contoh pemakaian]
    $guide = [
        'Layar Cadangan' => ['Fase 5 · nakhoda', 'Dua dadu Badai cukup dilawan satu kartu ini.'],
        'Meriam Haluan' => ['Fase 5 · nakhoda', 'Dibuka saat dadu menunjukkan Bajak Laut.'],
        'Kemudi Teguh' => ['Fase 5 · nakhoda', 'Dibuka saat dadu menunjukkan Karang.'],
        'Dayung Pinisi' => ['Fase 5 · nakhoda', 'Dibuka saat dadu menunjukkan Ombak Besar.'],
        'Kompas Emas' => ['Fase 5 · nakhoda', 'Simpan untuk rintangan yang tidak kamu punya kartunya.'],
        'Ombak Kiriman' => ['Fase 2 · saudagar', 'Mainkan sebelum turun supaya pesaing yang bertahan makin berisiko.'],
        'Teropong' => ['Fase 2 · saudagar', 'Intip dulu sebelum memutuskan Layar atau Jangkar.'],
        'Putar Haluan' => ['Fase 5 · nakhoda', 'Pakai saat hasil dadu tidak bisa kamu lawan.'],
        'Angin Buritan' => ['Fase 5 · nakhoda', 'Penyelamat saat pulau jauh memakai 4 dadu.'],
        'Sekoci' => ['Saat kapal karam', 'Tetap pulang membawa 1 rempah.'],
    ];
    $spices = ['pala', 'cengkeh', 'lada', 'kayu_manis', 'mutiara'];
@endphp
<div class="bg-ocean-700 px-5 py-14 text-center">
    <p class="eyebrow text-brass">Ensiklopedia Kartu</p>
    <h1 class="title">Semua kartu Spice Tides</h1>
    <p class="lead">185 kartu dalam lima jenis. Klik kartu dek atau peran untuk melihat bagian punggungnya.</p>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
        @foreach (['dek' => 'Kartu Dek · 73', 'peran' => 'Kartu Peran · 8', 'keputusan' => 'Kartu Keputusan · 16', 'rempah' => 'Kartu Rempah · 80', 'bantuan' => 'Kartu Bantuan · 8'] as $id => $label)
            <a href="#{{ $id }}" class="rounded-full border border-brass/60 px-4 py-2 hover:bg-brass hover:text-ocean">{{ $label }}</a>
        @endforeach
    </div>
</div>

<section id="dek" class="light px-5 py-14"><div class="mx-auto max-w-5xl">
    <h2 class="font-display text-3xl font-bold">Perlengkapan dan kartu spesial</h2>
    <p class="mt-2 text-lg">73 kartu, 63 × 88 mm. Tiap pemain mulai dengan 6 kartu, mengambil 2 lagi setiap akhir pelayaran, maksimal 8 di tangan.</p>
    <div class="mt-8 grid grid-cols-2 gap-5 md:grid-cols-5">
        @foreach ($ships as $card)
            <div x-data="{ back: false }">
                <button type="button" class="block w-full transition hover:-translate-y-2" @click="back = !back" :aria-pressed="back" aria-label="Balik kartu {{ $card->name }}">
                    <img :src="back ? '{{ $img('punggung-dek') }}' : '{{ $card->image_path ? asset('storage/'.$card->image_path) : $img((string) str($card->name)->slug()) }}'" src="{{ $img((string) str($card->name)->slug()) }}" alt="{{ $card->name }}" class="aspect-[5/7] w-full rounded-lg object-cover shadow-lg">
                </button>
                <h3 class="mt-2 flex justify-between font-display font-bold"><span>{{ $card->name }}</span><span class="text-terra">×{{ $card->quantity }}</span></h3>
                <p class="text-sm text-terra">{{ $guide[$card->name][0] ?? '' }}</p>
                <p>{{ $card->effect }}</p>
                <p class="mt-1 text-sm italic">{{ $guide[$card->name][1] ?? '' }}</p>
            </div>
        @endforeach
    </div>
</div></section>

<section id="peran" class="light border-t border-ocean-700/20 px-5 py-14"><div class="mx-auto max-w-5xl">
    <h2 class="font-display text-3xl font-bold">Delapan tokoh, delapan rahasia</h2>
    <p class="mt-2 text-lg">8 kartu, 63 × 88 mm. Dibagikan tertutup, dipakai sekali per permainan, lalu dibuka.</p>
    <div class="mt-8 grid grid-cols-2 gap-5 md:grid-cols-4">
        @foreach ($roles as $role)
            @php $face = $role->image_path ? asset('storage/'.$role->image_path) : $img((string) str($role->name)->slug()); @endphp
            <div x-data="{ back: false }">
                <button type="button" class="block w-full transition hover:-translate-y-2" @click="back = !back" :aria-pressed="back" aria-label="Balik kartu {{ $role->name }}">
                    <img src="{{ $face }}" :src="back ? '{{ $img('punggung-peran') }}' : '{{ $face }}'" alt="{{ $role->name }}" loading="lazy" class="aspect-[5/7] w-full rounded-lg object-cover shadow-lg">
                </button>
                <h3 class="mt-2 font-display font-bold">{{ $role->name }}</h3>
                <p class="text-sm text-terra">{{ $role->timing }}</p>
                <p>{{ $role->ability }}</p>
                <a class="text-terra underline" href="{{ route('role', str($role->name)->slug()) }}">Tips dan detail</a>
            </div>
        @endforeach
    </div>
</div></section>

<section id="keputusan" class="dark-band px-5 py-14"><div class="mx-auto max-w-5xl">
    <h2 class="font-display text-3xl font-bold">Layar atau Jangkar?</h2>
    <p class="mt-2 text-lg">16 kartu, 41 × 63 mm. Di Fase 3 semua saudagar memilih satu secara tertutup, lalu membukanya bersamaan.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-6 text-center">
        @foreach (['punggung-keputusan' => ['Punggung', 'Sama untuk kedua kartu'], 'layar' => ['Layar ×8', 'Lanjut ke pulau berikutnya'], 'jangkar' => ['Jangkar ×8', 'Turun dan ambil 1 rempah']] as $file => [$name, $text])
            <figure class="w-40"><img src="{{ $img($file) }}" alt="{{ $name }}" class="w-full rounded-lg shadow-lg"><figcaption class="mt-2"><b class="block font-display">{{ $name }}</b>{{ $text }}</figcaption></figure>
        @endforeach
    </div>
</div></section>

<section id="rempah" class="light px-5 py-14" x-data="{ at: 2 }"><div class="mx-auto max-w-5xl">
    <h2 class="font-display text-3xl font-bold">Harta dari delapan pulau</h2>
    <p class="mt-2 text-lg">80 kartu, 41 × 31,5 mm. Tiap pulau berisi 10 kartu (2 per jenis) yang tidak diisi ulang.</p>
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ($islands as $k => $island)
            <button type="button" class="rounded-md border border-ocean-700 px-3 py-2 font-display text-sm font-bold" :class="at === {{ $k }} && 'bg-ocean-700 text-brass'" @click="at = {{ $k }}">{{ $island->name }}</button>
        @endforeach
    </div>
    @foreach ($islands as $k => $island)
        <div x-show="at === {{ $k }}" x-cloak class="mt-6 grid grid-cols-3 gap-4 md:grid-cols-5">
            @foreach ($island->spiceCards->sortBy(fn ($c) => array_search($c->type->value, $spices)) as $card)
                <figure>
                    <div class="relative overflow-hidden rounded-lg shadow-lg"><img src="{{ $img($card->type->value) }}" alt="{{ $card->name }}" class="w-full"><span class="absolute left-0 top-0 w-2/5 rounded-br-lg bg-sand text-center font-display text-2xl font-bold text-terra">+{{ $card->points }}</span></div>
                    <figcaption class="mt-1 text-center font-display font-bold">{{ $card->name }}</figcaption>
                </figure>
            @endforeach
        </div>
    @endforeach
    <div class="mt-8 grid grid-cols-3 gap-3 text-center">
        @foreach (['+3' => '3 kartu jenis sama', '+4' => '3 jenis berbeda', '+10' => '5 jenis berbeda'] as $n => $text)
            <p class="rounded-lg bg-ocean-700 p-3 text-sand"><b class="block font-display text-2xl text-brass">{{ $n }}</b>{{ $text }}</p>
        @endforeach
    </div>
    <div class="mt-6 overflow-x-auto rounded-lg bg-white">
        <table class="w-full text-left">
            <tr class="bg-ocean-700 text-brass"><th class="p-2">Pulau</th><th>Dadu</th><th>Pala</th><th>Cengkeh</th><th>Lada</th><th>Kayu Manis</th><th>Mutiara</th></tr>
            @foreach ($islands as $island)
                <tr class="border-t"><td class="p-2">{{ $island->name }}</td><td>{{ $island->level }}</td>@foreach ($spices as $type)<td class="font-bold text-terra">{{ $island->spiceCards->first(fn ($c) => $c->type->value === $type)?->points }}</td>@endforeach</tr>
            @endforeach
        </table>
    </div>
</div></section>

<section id="bantuan" class="dark-band px-5 py-14 text-center"><div class="mx-auto max-w-3xl">
    <h2 class="font-display text-3xl font-bold">Kartu bantuan</h2>
    <p class="mt-2 text-lg">8 kartu A6. Ringkasan aturan supaya pemain baru bisa langsung ikut.</p>
    <div class="mt-8 grid gap-6 sm:grid-cols-2">
        @foreach (['bantuan-giliran' => 'Urutan giliran', 'bantuan-dadu' => 'Dadu rintangan dan bonus koleksi'] as $file => $label)
            <figure><img src="{{ $img($file) }}" alt="{{ $label }}" loading="lazy" class="w-full rounded-lg shadow-lg"><figcaption class="mt-2">{{ $label }}</figcaption></figure>
        @endforeach
    </div>
</div></section>
</x-layouts.app>

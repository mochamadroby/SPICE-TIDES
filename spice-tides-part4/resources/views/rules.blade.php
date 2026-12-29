<x-layouts.app title="Aturan Permainan">
<article class="mx-auto max-w-2xl space-y-6 px-5 py-10 leading-relaxed">
    <h1 class="font-display text-3xl text-brass-300">Aturan permainan</h1>
    @foreach (['Persiapan' => '2 sampai 4 pemain. Setiap pemain mengambil satu kartu peran dan memulai di Sunda Kelapa.', 'Giliran' => 'Berlayar ke pulau berikutnya, lalu ambil kartu rempah di pulau itu.', 'Kapal' => 'Tukarkan poin rempah dengan kartu kapal untuk meningkatkan geladak.', 'Menang' => 'Permainan selesai saat ada kapal tiba di Pulau Emas. Poin terbanyak menang.'] as $title => $text)
        <section><h2 class="font-display text-xl text-biolum">{{ $title }}</h2><p>{{ $text }}</p></section>
    @endforeach
</article>
</x-layouts.app>

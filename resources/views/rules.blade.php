<x-layouts.app title="Aturan Permainan">
<article class="light px-5 py-14"><div class="mx-auto max-w-2xl space-y-8 leading-relaxed">
    <h1 class="font-display text-3xl font-bold">Aturan permainan</h1>
    @foreach ([
        'Tujuan' => ['Kumpulkan poin rempah tertinggi. Permainan berakhir di akhir pelayaran saat ada pemain mencapai 50 poin, atau saat rempah semua pulau habis.'],
        'Persiapan' => ['Letakkan kapal dan semua pion di Sunda Kelapa.', 'Taruh 10 kartu rempah tertutup di setiap pulau.', 'Bagikan 6 kartu dek dan 1 kartu peran rahasia ke tiap pemain, beserta kartu Layar, Jangkar, dan bantuan.', 'Pemain termuda menjadi nakhoda pertama dan memegang 4 dadu.'],
        'Lima fase' => ['1. Nakhoda melempar dadu sebanyak angka di pulau tujuan.', '2. Selama 10 detik saudagar boleh menyodorkan 1 kartu perlengkapan, memainkan kartu spesial Fase 2, atau diam.', '3. Semua saudagar membuka Layar atau Jangkar bersamaan.', '4. Yang memilih Jangkar mengambil 1 rempah pulau saat ini dan keluar dari pelayaran.', '5. Nakhoda membuka 1 kartu untuk tiap jenis rintangan. Berhasil: kapal maju. Gagal atau menolak: kapal karam.'],
        'Dadu rintangan' => ['1 Badai: Layar Cadangan', '2 Bajak Laut: Meriam Haluan', '3 Karang: Kemudi Teguh', '4 Ombak Besar: Dayung Pinisi', '5 Pusaran: lempar ulang dadu itu', '6 Sisi Kosong: tidak perlu kartu', 'Kompas Emas melawan rintangan apa pun.'],
        'Akhir pelayaran' => ['Terjadi saat kapal karam, semua saudagar turun, atau kapal tiba di Pulau Emas.', 'Kapal kembali ke Sunda Kelapa dan tiap pemain mengambil 2 kartu dek (maksimal 8 di tangan).', 'Nakhoda baru adalah pemain di kiri nakhoda terakhir. Rempah tidak diisi ulang.'],
        'Bonus koleksi' => ['3 rempah sejenis: +3', '3 jenis berbeda: +4', '5 jenis berbeda: +10'],
        'Variasi 4–5 pemain' => ['5 kartu rempah per pulau, target 40 poin.'],
    ] as $title => $lines)
        <section><h2 class="font-display text-xl font-bold text-terra">{{ $title }}</h2>@foreach ($lines as $line)<p class="mt-1">{{ $line }}</p>@endforeach</section>
    @endforeach
</div></article>
</x-layouts.app>

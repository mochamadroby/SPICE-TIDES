<x-layouts.app title="Pre-order & Kontak | SPICE TIDES">
@php($input = 'mt-1 w-full rounded-lg border-2 border-ocean-700 bg-white px-3 py-2')
<div class="light px-5 py-12">
    <p class="eyebrow text-center text-terra">Pre-order & Kontak</p>
    <h1 class="title text-center">Amankan kotak Spice Tides-mu</h1>
    <div class="mx-auto mt-10 grid max-w-5xl items-start gap-6 md:grid-cols-[3fr_2fr]">
        <form method="POST" action="{{ route('preorder') }}" class="space-y-4 rounded-2xl border-2 border-brass bg-white/70 p-6" x-data="{ busy: false }" @submit="busy = true" :aria-busy="busy">
            @csrf
            <h2 class="font-display text-xl font-bold" style="font-variant: small-caps">Form pre-order</h2>
            @if (session('ok'))<p role="status" class="rounded border border-brass p-3">{{ session('ok') }}</p>@endif
            @foreach ($errors->all() as $error)<p role="alert" class="text-terra">{{ $error }}</p>@endforeach
            <label class="block">Nama lengkap<input class="{{ $input }}" name="name" value="{{ old('name') }}" placeholder="Nama kamu" required></label>
            <label class="block">Email<input class="{{ $input }}" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>
            <div class="grid grid-cols-2 gap-3">
                <label class="block">Jumlah pesanan<input class="{{ $input }}" type="number" name="quantity" min="1" max="10" value="{{ old('quantity', 1) }}" required></label>
                <p>Harga per kotak<span class="mt-2 block font-display text-xl font-bold text-terra">{{ config('spice.price') }}</span></p>
            </div>
            <label class="block">Pesan (opsional)<textarea class="{{ $input }}" name="note" rows="3" placeholder="Tulis pertanyaan atau catatan">{{ old('note') }}</textarea></label>
            <button class="btn btn-gold w-full" :class="busy && 'shimmer'">Kirim Pre-order</button>
        </form>
        <div class="space-y-4">
            <img src="{{ asset('img/isi-kotak.jpg') }}" alt="Tata letak isi kotak" class="w-full rounded-xl border-2 border-brass">
            <div class="rounded-xl bg-ocean-700 p-5 text-sand">
                <h2 class="font-display text-brass" style="font-variant: small-caps">Isi kotak</h2>
                <ul class="mt-2 list-disc pl-5 text-base">
                    @foreach (['Papan peta 8 pulau', '73 kartu dek, 8 kartu peran, 16 kartu keputusan', '80 kartu rempah, 8 kartu bantuan', '4 dadu rintangan, miniatur kapal pinisi, 8 pion saudagar', 'Buku aturan'] as $item)<li>{{ $item }}</li>@endforeach
                </ul>
            </div>
            <div class="rounded-xl border border-brass bg-white/70 p-5">
                <h2 class="font-display font-bold" style="font-variant: small-caps">Hubungi tim</h2>
                <p>Email: {{ config('spice.email') }}</p>
                <p>Instagram: {{ config('spice.instagram') }}</p>
                <p>WhatsApp: {{ config('spice.whatsapp') }}</p>
                <p>Telkom University, Bandung</p>
            </div>
        </div>
    </div>
</div>
</x-layouts.app>

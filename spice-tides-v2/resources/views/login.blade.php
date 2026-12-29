<x-layouts.app title="Masuk | SPICE TIDES">
@php($input = 'mt-1 w-full rounded-lg border-2 border-ocean-700 bg-white px-3 py-2')
<div class="light grid md:grid-cols-2" x-data="{ tab: @js(old('name') ? 'daftar' : 'masuk'), busy: false }">
    <div class="relative isolate hidden overflow-hidden px-8 py-24 text-center text-sand md:block">
        <div data-parallax="0.15" class="absolute -inset-y-16 inset-x-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(rgb(21 44 58 / .55), rgb(21 44 58 / .75)), url('{{ asset('img/map.jpg') }}')"></div>
        <img src="{{ asset('img/logo.png') }}" alt="SPICE TIDES" class="mx-auto w-64">
        <p class="mt-4 text-2xl italic">Berani berlayar sampai Pulau Emas?</p>
        <p class="mt-3">Masuk untuk menyimpan skor Coba Main dan tampil di Papan Peringkat.</p>
    </div>
    <div class="flex items-center justify-center px-5 py-16">
        <div class="w-full max-w-md rounded-2xl border-2 border-brass bg-white/70 p-7">
            <div class="grid grid-cols-3 gap-1 rounded-lg bg-sand-600/30 p-1">
                @foreach (['masuk' => 'Masuk', 'daftar' => 'Daftar', 'admin' => 'Admin'] as $key => $label)
                    <button type="button" class="rounded-md py-2 font-display text-sm font-bold" :class="tab === '{{ $key }}' && 'bg-ocean-700 text-brass'" :aria-pressed="tab === '{{ $key }}'" @click="tab = '{{ $key }}'">{{ $label }}</button>
                @endforeach
            </div>
            <h1 class="mt-5 font-display text-2xl font-bold" style="font-variant: small-caps" x-text="tab === 'daftar' ? 'Buat akun saudagar' : (tab === 'admin' ? 'Ruang syahbandar' : 'Selamat datang kembali')">Selamat datang kembali</h1>
            @foreach ($errors->all() as $error)<p role="alert" class="mt-2 text-terra">{{ $error }}</p>@endforeach
            <form method="POST" action="{{ route('login') }}" class="mt-4 space-y-4" x-show="tab !== 'daftar'" @submit="busy = true">
                @csrf
                <label class="block">Email<input class="{{ $input }}" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>
                <label class="block">Kata sandi<input class="{{ $input }}" type="password" name="password" placeholder="Minimal 8 karakter" required></label>
                <button class="btn btn-gold w-full" :class="busy && 'shimmer'">Masuk</button>
            </form>
            <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4" x-show="tab === 'daftar'" x-cloak @submit="busy = true">
                @csrf
                <label class="block">Nama<input class="{{ $input }}" name="name" value="{{ old('name') }}" required></label>
                <label class="block">Email<input class="{{ $input }}" type="email" name="email" required></label>
                <label class="block">Kata sandi<input class="{{ $input }}" type="password" name="password" minlength="8" required></label>
                <label class="block">Ulangi kata sandi<input class="{{ $input }}" type="password" name="password_confirmation" minlength="8" required></label>
                <button class="btn btn-gold w-full" :class="busy && 'shimmer'">Daftar</button>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>

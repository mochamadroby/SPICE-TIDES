<x-layouts.app title="Masuk | SPICE TIDES">
@php
    $input = 'mt-1 w-full border-0 border-b-2 border-ocean bg-transparent px-0 py-2 text-lg focus:border-terra focus:ring-0';
@endphp
<div class="flex items-center justify-center bg-cover bg-center px-4 py-12" style="background-image: linear-gradient(90deg, rgb(12 30 42 / .5), rgb(12 30 42 / .2)), url('{{ asset('img/map.jpg') }}')" x-data="{ tab: @js(old('name') ? 'daftar' : 'masuk'), busy: false }">
    <div class="paper w-full max-w-md rounded-md px-8 py-10">
        <h1 class="font-display text-3xl font-bold" x-text="tab === 'daftar' ? 'Daftar jadi saudagar' : 'Naik ke kapal'">Naik ke kapal</h1>
        <p class="mt-1">Masuk supaya skormu tercatat di Buku Syahbandar.</p>
        @foreach ($errors->all() as $error)<p role="alert" class="mt-3 text-terra">{{ $error }}</p>@endforeach
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" x-show="tab === 'masuk'" @submit="busy = true">
            @csrf
            <label class="block">Email<input class="{{ $input }}" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
            <label class="block">Kata sandi<input class="{{ $input }}" type="password" name="password" autocomplete="current-password" required></label>
            <button class="btn btn-gold w-full !py-4" :class="busy && 'shimmer'">Masuk</button>
        </form>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5" x-show="tab === 'daftar'" x-cloak @submit="busy = true">
            @csrf
            <label class="block">Nama<input class="{{ $input }}" name="name" value="{{ old('name') }}" required></label>
            <label class="block">Email<input class="{{ $input }}" type="email" name="email" required></label>
            <label class="block">Kata sandi (minimal 8)<input class="{{ $input }}" type="password" name="password" minlength="8" required></label>
            <label class="block">Ulangi kata sandi<input class="{{ $input }}" type="password" name="password_confirmation" minlength="8" required></label>
            <button class="btn btn-gold w-full !py-4" :class="busy && 'shimmer'">Daftar</button>
        </form>
        <p class="mt-5 text-center"><button type="button" class="underline" @click="tab = tab === 'masuk' ? 'daftar' : 'masuk'" x-text="tab === 'masuk' ? 'Belum punya akun? Daftar' : 'Sudah punya akun? Masuk'">Belum punya akun? Daftar</button></p>
    </div>
</div>
</x-layouts.app>

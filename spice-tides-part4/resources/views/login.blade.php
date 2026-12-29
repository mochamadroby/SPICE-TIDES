<x-layouts.app title="Masuk">
    <form method="POST" action="{{ route('login') }}" class="mx-auto max-w-sm space-y-4 px-5 py-16" x-data="{ busy: false }" @submit="busy = true" :aria-busy="busy">
        @csrf
        <h1 class="font-display text-3xl text-brass-300">Masuk</h1>
        @error('email')<p role="alert" class="text-red-300">{{ $message }}</p>@enderror
        <label class="block">Email<input class="field" type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="block">Password<input class="field" type="password" name="password" required></label>
        <button class="btn btn-gold w-full" :class="busy && 'shimmer'">Masuk</button>
    </form>
</x-layouts.app>

<x-layouts.app title="Pre-order SPICE TIDES">
    <form method="POST" action="{{ route('preorder') }}" class="mx-auto max-w-lg space-y-4 px-5 py-14" x-data="{ busy: false }" @submit="busy = true" :aria-busy="busy">
        @csrf
        <h1 class="font-display text-3xl text-brass">Pre-order Spice Tides</h1>
        @if (session('ok'))<p role="status" class="rounded border border-brass p-3">{{ session('ok') }}</p>@endif
        @foreach ($errors->all() as $error)<p role="alert" class="text-red-300">{{ $error }}</p>@endforeach
        <label class="block">Nama<input class="field" name="name" value="{{ old('name') }}" required></label>
        <label class="block">Email<input class="field" type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="block">Nomor WhatsApp<input class="field" name="phone" value="{{ old('phone') }}" required></label>
        <label class="block">Jumlah kotak<input class="field" type="number" name="quantity" min="1" max="10" value="{{ old('quantity', 1) }}" required></label>
        <label class="block">Catatan<textarea class="field" name="note" rows="3">{{ old('note') }}</textarea></label>
        <button class="btn btn-gold w-full" :class="busy && 'shimmer'">Kirim pre-order</button>
    </form>
</x-layouts.app>

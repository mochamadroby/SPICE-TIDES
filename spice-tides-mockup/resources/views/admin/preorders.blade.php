<x-layouts.app title="Pre-order">
    <div class="mx-auto max-w-4xl px-5 py-10">
        <x-btn variant="ghost" :href="url('/admin/role-cards')">Kembali</x-btn>
        <h1 class="my-4 font-display text-2xl text-brass">Daftar pre-order</h1>
        @if (session('ok'))<p role="status" class="mb-3">{{ session('ok') }}</p>@endif
        @forelse ($orders as $order)
            <div class="flex items-center justify-between gap-3 border-b border-sand/20 py-3">
                <p>{{ $order->name }} · {{ $order->email }} · {{ $order->phone }} · {{ $order->quantity }} kotak<br><span class="text-sm">{{ $order->note }}</span></p>
                <form method="POST" action="{{ route('admin.preorders.destroy', $order) }}" onsubmit="return confirm('Hapus pre-order ini?')">@csrf @method('DELETE') <x-btn type="submit" variant="ghost">Hapus</x-btn></form>
            </div>
        @empty
            <p>Belum ada pre-order.</p>
        @endforelse
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-layouts.app>

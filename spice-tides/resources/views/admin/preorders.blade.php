<x-layouts.admin title="Pesanan & Pesan">
    <div class="rounded-xl bg-white p-4">
        @forelse ($orders as $order)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b py-3">
                <p><b>{{ $order->name }}</b> · {{ $order->email }} · {{ $order->quantity }} kotak<br><span class="text-sm">{{ $order->note }}</span></p>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.preorders.update', $order) }}">@csrf @method('PUT')
                        <select name="status" class="rounded-lg border-2 border-ocean-700 p-1" aria-label="Status" onchange="this.form.submit()">@foreach (['baru', 'diproses', 'selesai'] as $s)<option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
                    </form>
                    <form method="POST" action="{{ route('admin.preorders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini?')">@csrf @method('DELETE') <button class="rounded-md border border-terra px-3 py-1 text-terra">Hapus</button></form>
                </div>
            </div>
        @empty
            <p>Belum ada pesanan.</p>
        @endforelse
        <div class="mt-3">{{ $orders->links() }}</div>
    </div>
</x-layouts.admin>

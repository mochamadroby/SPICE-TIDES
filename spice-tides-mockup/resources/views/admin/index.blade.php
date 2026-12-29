<x-layouts.app title="Admin">
<div class="mx-auto max-w-6xl px-5 py-10">
    <nav class="mb-6 flex flex-wrap gap-2">
        @foreach (['role-cards' => 'Peran', 'islands' => 'Pulau', 'spice-cards' => 'Rempah', 'ship-cards' => 'Kapal'] as $t => $label)
            <x-btn variant="ghost" :href="route('admin.'.$t.'.index')">{{ $label }}</x-btn>
        @endforeach
        <x-btn variant="ghost" :href="route('admin.preorders')">Pre-order</x-btn>
        <form method="POST" action="{{ route('logout') }}">@csrf <x-btn type="submit" variant="ghost">Keluar</x-btn></form>
    </nav>
    @if (session('ok'))<p role="status" class="mb-4 text-biolum">{{ session('ok') }}</p>@endif
    @foreach ($errors->all() as $error)<p role="alert" class="text-red-300">{{ $error }}</p>@endforeach
    <div class="mb-4 flex items-center justify-between">
        <h1 class="font-display text-2xl text-brass-300">{{ $c['title'] }}</h1>
        <x-btn :href="route('admin.'.$c['type'].'.create')">Tambah</x-btn>
    </div>
    <table class="w-full text-left text-sm">
        @forelse ($items as $item)
            <tr class="border-b border-sand-600/20">
                <td class="py-3">{{ $item->name }}</td>
                @if ($c['type'] === 'role-cards')<td>{{ $item->model_path ? '3D ada' : 'Belum ada 3D' }}</td>@endif
                <td class="flex justify-end gap-2 py-2">
                    <x-btn variant="ghost" :href="route('admin.'.$c['type'].'.edit', $item)">Ubah</x-btn>
                    <form method="POST" action="{{ route('admin.'.$c['type'].'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE') <x-btn type="submit" variant="ghost">Hapus</x-btn>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td class="py-6">Belum ada data. Klik Tambah.</td></tr>
        @endforelse
    </table>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
</x-layouts.app>

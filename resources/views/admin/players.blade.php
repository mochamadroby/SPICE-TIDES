<x-layouts.admin title="Pemain, Skor & Galeri">
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-4">
            <h2 class="font-display font-bold">Pemain terdaftar</h2>
            @forelse ($players as $p)<p class="border-b py-2">{{ $p->name }} · {{ $p->email }}</p>@empty<p>Belum ada pemain.</p>@endforelse
            <div class="mt-3">{{ $players->links() }}</div>
        </section>
        <section class="rounded-xl bg-white p-4">
            <h2 class="font-display font-bold">Skor</h2>
            @forelse ($scores as $s)
                <div class="flex justify-between border-b py-2"><span>{{ $s->user->name }}: {{ $s->points }} poin</span>
                    <form method="POST" action="{{ route('admin.scores.destroy', $s) }}" onsubmit="return confirm('Hapus skor ini?')">@csrf @method('DELETE') <button class="text-terra underline">Hapus</button></form>
                </div>
            @empty
                <p>Belum ada skor.</p>
            @endforelse
            <div class="mt-3">{{ $scores->links() }}</div>
        </section>
        <form method="POST" action="{{ route('admin.photo') }}" enctype="multipart/form-data" class="space-y-3 rounded-xl bg-white p-4">
            @csrf
            <h2 class="font-display font-bold">Galeri: foto playtest (JPG)</h2>
            <label class="block">Posisi <select name="slot" class="rounded-lg border-2 border-ocean-700 p-1"><option>1</option><option>2</option><option>3</option></select></label>
            <input type="file" name="photo" accept=".jpg,.jpeg" required>
            <button class="btn btn-gold">Unggah</button>
        </form>
    </div>
</x-layouts.admin>

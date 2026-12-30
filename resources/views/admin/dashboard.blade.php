<x-layouts.admin title="Ringkasan">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ($stats as $label => $n)
            <div class="lift !border-0 !border-t-4 !border-brass !bg-white"><p class="text-sm">{{ $label }}</p><p class="font-display text-4xl font-bold">{{ $n }}</p></div>
        @endforeach
    </div>
    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[5fr_3fr]">
        <section class="overflow-x-auto rounded-xl bg-white p-4">
            <div class="flex justify-between"><h2 class="font-display font-bold">Pesanan terbaru</h2><a class="text-terra underline" href="{{ route('admin.preorders') }}">Lihat semua</a></div>
            <table class="mt-3 w-full text-left">
                <tr class="bg-ocean-700 text-brass"><th class="p-2">Nama</th><th>Email</th><th>Jumlah</th><th>Status</th></tr>
                @forelse ($orders as $o)
                    <tr class="border-b"><td class="p-2">{{ $o->name }}</td><td>{{ $o->email }}</td><td>{{ $o->quantity }}</td><td>{{ ucfirst($o->status) }}</td></tr>
                @empty
                    <tr><td class="p-2" colspan="4">Belum ada pesanan.</td></tr>
                @endforelse
            </table>
        </section>
        <section class="rounded-xl bg-white p-4">
            <h2 class="font-display font-bold">Skor tertinggi</h2>
            @forelse ($scores as $s)
                <p class="flex justify-between border-b py-2"><span>{{ $loop->iteration }}. {{ $s->user->name }}</span><b class="text-terra">{{ $s->points }}</b></p>
            @empty
                <p class="py-2">Belum ada skor.</p>
            @endforelse
            <a class="btn mt-3 w-full bg-ocean-700 text-sand" href="{{ route('admin.role-cards.index') }}">Kelola Peran</a>
        </section>
    </div>
</x-layouts.admin>

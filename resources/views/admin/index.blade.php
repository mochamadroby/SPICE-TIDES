<x-layouts.admin :title="'Kelola '.$c['title']">
@php
    $input = 'mt-1 w-full rounded-lg border-2 border-ocean-700 bg-white px-3 py-2';
@endphp
<div class="grid items-start gap-6 xl:grid-cols-[3fr_2fr]">
    <section class="overflow-x-auto rounded-xl bg-white p-4">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <form><label>Cari <input class="rounded-lg border-2 border-ocean-700 px-3 py-2" name="q" value="{{ $search }}" placeholder="Nama"></label></form>
            <a class="btn btn-gold" href="{{ route('admin.'.$c['type'].'.create') }}">+ Tambah {{ $c['title'] }}</a>
        </div>
        <table class="w-full text-left">
            <tr class="bg-ocean-700 text-brass">@foreach (array_keys($c['columns']) as $heading)<th class="p-2">{{ $heading }}</th>@endforeach<th class="p-2 text-right">Aksi</th></tr>
            @forelse ($items as $row)
                <tr class="border-b {{ $item?->is($row) ? 'bg-brass/20' : '' }}">
                    @foreach ($c['columns'] as $get)<td class="p-2">{{ $get($row) }}</td>@endforeach
                    <td class="p-2"><div class="flex justify-end gap-2">
                        <a class="rounded-md bg-ocean-700 px-3 py-1 text-sand" href="{{ route('admin.'.$c['type'].'.edit', $row) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.'.$c['type'].'.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE') <button class="rounded-md border border-terra px-3 py-1 text-terra">Hapus</button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td class="p-4" colspan="9">Belum ada data.</td></tr>
            @endforelse
        </table>
        <div class="mt-3">{{ $items->links() }}</div>
    </section>

    @if ($editing)
        <form method="POST" enctype="multipart/form-data" class="space-y-3 rounded-xl border-2 border-brass bg-white p-5" x-data="{ busy: false }" @submit="busy = true" :aria-busy="busy"
              action="{{ $item ? route('admin.'.$c['type'].'.update', $item) : route('admin.'.$c['type'].'.store') }}">
            @csrf
            @if ($item) @method('PUT') @endif
            <h2 class="font-display text-xl font-bold" style="font-variant: small-caps">{{ $item ? 'Ubah: '.$item->name : 'Tambah '.$c['title'] }}</h2>
            @foreach ($c['fields'] as $name => $field)
                @php
                    $value = old($name, $item ? $item->$name : ($field[2] ?? null));
                    $value = $value instanceof \BackedEnum ? $value->value : $value;
                @endphp
                <label class="block">{{ $field[0] }}
                    @if ($field[1] === 'textarea')
                        <textarea class="{{ $input }}" name="{{ $name }}" rows="3">{{ $value }}</textarea>
                    @elseif ($field[1] === 'select')
                        <select class="{{ $input }}" name="{{ $name }}">@foreach ($field[3] as $key => $label)<option value="{{ $key }}" @selected($value == $key)>{{ $label }}</option>@endforeach</select>
                    @elseif ($field[1] === 'checkbox')
                        <input type="hidden" name="{{ $name }}" value="0"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)>
                    @else
                        <input class="{{ $input }}" type="{{ $field[1] }}" name="{{ $name }}" value="{{ $value }}">
                    @endif
                </label>
            @endforeach
            @foreach ($c['files'] as $file => $label)
                <label class="block rounded-lg border-2 border-dashed border-brass p-3">{{ $label }}
                    <input class="mt-1 block w-full text-sm" type="file" name="{{ $file }}" accept="{{ $file === 'model' ? '.glb' : 'image/*' }}">
                </label>
            @endforeach
            <div class="grid grid-cols-2 gap-3">
                <button class="btn btn-gold" :class="busy && 'shimmer'">Simpan</button>
                <a class="btn border-2 border-ocean-700" href="{{ route('admin.'.$c['type'].'.index') }}">Batal</a>
            </div>
        </form>
    @else
        <p class="rounded-xl border-2 border-dashed border-brass p-6">Pilih <b>Ubah</b> atau <b>Tambah</b> untuk membuka formulir.</p>
    @endif
</div>
</x-layouts.admin>

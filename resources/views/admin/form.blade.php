<x-layouts.app title="Admin">
<form method="POST" enctype="multipart/form-data" class="mx-auto max-w-2xl space-y-4 px-5 py-10" x-data="{ busy: false }" @submit="busy = true" :aria-busy="busy"
      action="{{ $item ? route('admin.'.$c['type'].'.update', $item) : route('admin.'.$c['type'].'.store') }}">
    @csrf
    @if ($item) @method('PUT') @endif
    <h1 class="font-display text-2xl text-brass-300">{{ $item ? 'Ubah' : 'Tambah' }} {{ $c['title'] }}</h1>
    @foreach ($errors->all() as $error)<p role="alert" class="text-red-300">{{ $error }}</p>@endforeach
    @foreach ($c['fields'] as $name => $field)
        @php
            $value = old($name, $item ? $item->$name : ($field[1] ?? null));
            $value = $value instanceof \BackedEnum ? $value->value : $value;
        @endphp
        <label class="block text-sm">{{ ['level' => 'Dadu rintangan', 'ability' => 'Skill', 'timing' => 'Kapan dipakai', 'sort' => 'Urutan', 'description' => 'Deskripsi / kutipan'][$name] ?? str($name)->headline() }}
            @if ($field[0] === 'textarea')
                <textarea class="field" name="{{ $name }}" rows="3">{{ $value }}</textarea>
            @elseif ($field[0] === 'select')
                <select class="field" name="{{ $name }}">
                    @foreach ($field[2] as $key => $label)<option value="{{ $key }}" @selected($value == $key)>{{ $label }}</option>@endforeach
                </select>
            @elseif ($field[0] === 'checkbox')
                <input type="hidden" name="{{ $name }}" value="0"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)>
            @else
                <input class="field" type="{{ $field[0] }}" step="any" name="{{ $name }}" value="{{ $value }}">
            @endif
        </label>
    @endforeach
    @foreach ($c['files'] as $file)
        <label class="block text-sm">{{ ['image' => 'Gambar kartu', 'marker' => 'Gambar penanda', 'model' => 'Model 3D (.glb, maks 20 MB)'][$file] }}
            <input class="field" type="file" name="{{ $file }}" accept="{{ $file === 'model' ? '.glb' : 'image/*' }}">
        </label>
    @endforeach
    <button class="btn btn-gold" :class="busy && 'shimmer'">Simpan</button>
</form>
</x-layouts.app>

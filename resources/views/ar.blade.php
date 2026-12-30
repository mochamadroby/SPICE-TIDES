<x-layouts.app title="AR Kartu Peran">
<script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer@4.0.0/dist/model-viewer.min.js"></script>
<div class="mx-auto max-w-6xl px-5 py-10">
    <h1 class="font-display text-3xl text-brass-300">Kartu peran dalam 3D</h1>
    <div class="my-5">
        <p class="mb-3">Untuk memindai kartu dengan AR, pakai aplikasi SPICE TIDES.</p>
        <x-btn :href="route('download')">Download aplikasi</x-btn>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($roles as $role)
            <x-card :title="$role->name">
                @if ($role->image_path)<img src="{{ asset('storage/'.$role->image_path) }}" alt="Kartu {{ $role->name }}" class="mb-3 w-full rounded">@endif
                @if ($role->model_path)
                    <model-viewer src="{{ asset('storage/'.$role->model_path) }}" alt="Model 3D {{ $role->name }}" camera-controls auto-rotate style="width:100%;height:14rem">
                        <div slot="poster" class="shimmer h-full w-full" aria-busy="true"></div>
                    </model-viewer>
                @else
                    <span class="flex h-56 items-center justify-center rounded border border-dashed border-sand-600/40">Model 3D belum diunggah</span>
                @endif
                <span class="block">{{ $role->ability }}</span>
            </x-card>
        @endforeach
    </div>
</div>
</x-layouts.app>

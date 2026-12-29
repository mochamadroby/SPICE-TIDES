<x-layouts.app title="AR Kartu Peran">
<script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer@4.0.0/dist/model-viewer.min.js"></script>
<div class="mx-auto max-w-6xl px-5 py-10">
    <h1 class="font-display text-3xl text-brass-300">Kartu peran dalam 3D</h1>
    <div class="my-5">
        @if ($hasMind)
            <x-btn :href="route('ar.camera')">Buka kamera AR</x-btn>
        @else
            <p>Kamera AR aktif setelah admin mengunggah file penanda. Model 3D tetap bisa dilihat di bawah.</p>
        @endif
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

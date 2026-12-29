<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kamera AR</title>
    <script src="https://aframe.io/releases/1.5.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mind-ar@1.2.5/dist/mindar-image-aframe.prod.js"></script>
    <style>
        body { margin: 0; font-family: sans-serif; }
        #cover { position: fixed; inset: 0; z-index: 5; background: linear-gradient(100deg, #0A1F33 30%, #1b4a6b 50%, #0A1F33 70%); background-size: 200% 100%; animation: s 1.3s linear infinite; }
        @keyframes s { from { background-position: 200% 0 } to { background-position: -200% 0 } }
        #info { position: fixed; z-index: 10; left: 12px; bottom: 12px; padding: 10px 14px; border-radius: 8px; background: #F5E6C8; color: #0A1F33; }
    </style>
</head>
<body>
    <div id="cover" aria-busy="true" aria-label="Menyiapkan kamera"></div>
    <a id="info" href="{{ route('ar') }}">Kembali</a>
    <a-scene mindar-image="imageTargetSrc: {{ asset('storage/ar/roles.mind') }}; uiLoading: no; uiScanning: yes" vr-mode-ui="enabled: false" device-orientation-permission-ui="enabled: false">
        <a-camera position="0 0 0" look-controls="enabled: false"></a-camera>
        <a-light type="ambient" intensity="1.2"></a-light>
        @foreach ($roles as $role)
            <a-entity mindar-image-target="targetIndex: {{ $role->target_index }}" data-id="{{ $role->id }}" data-code="{{ $role->code }}">
                <a-gltf-model src="{{ asset('storage/'.$role->model_path) }}" scale="0.5 0.5 0.5" rotation="90 0 0"></a-gltf-model>
            </a-entity>
        @endforeach
    </a-scene>
    <script>
        const scene = document.querySelector('a-scene');
        const cover = document.getElementById('cover');
        scene.addEventListener('arReady', () => cover.remove());
        scene.addEventListener('arError', () => { cover.remove(); document.getElementById('info').textContent = 'Kamera tidak bisa dibuka. Ketuk untuk melihat model tanpa kamera.'; });
        document.querySelectorAll('[data-id]').forEach((el) => el.addEventListener('targetFound', () => {
            fetch('/api/v1/ar-marker-logs', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ role_card_id: Number(el.dataset.id), marker_code: el.dataset.code }),
            }).catch(() => {});
        }));
    </script>
</body>
</html>

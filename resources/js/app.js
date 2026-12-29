import Alpine from 'alpinejs';
import './play';

Alpine.data('islandMap', () => ({
    islands: [],
    index: 2,
    busy: true,
    failed: false,
    get island() { return this.islands[this.index]; },
    init() { this.load(); },
    async load() {
        this.busy = true;
        this.failed = false;
        try {
            const res = await fetch('/api/v1/islands?per_page=50', { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            this.islands = (await res.json()).data.filter((i) => i.is_active).sort((a, b) => a.sequence - b.sequence);
            this.index = Math.min(this.index, Math.max(this.islands.length - 1, 0));
        } catch {
            this.failed = true;
        } finally {
            this.busy = false;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

// Parallax: each [data-parallax] layer shifts by (distance from screen centre × speed).
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const layers = [...document.querySelectorAll('[data-parallax]')];
    let queued = false;
    const draw = () => {
        queued = false;
        const middle = window.innerHeight / 2;
        layers.forEach((el) => {
            const box = el.parentElement.getBoundingClientRect();
            const isHero = el.closest('#beranda');
            const distance = isHero ? -box.top : middle - (box.top + box.height / 2);
            const limit = isHero ? 160 : 40;
            const y = Math.max(-limit, Math.min(limit, distance * Number(el.dataset.parallax)));
            el.style.translate = `0 ${y}px`;
        });
    };
    const request = () => { if (!queued) { queued = true; requestAnimationFrame(draw); } };
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    draw();
}

import Alpine from 'alpinejs';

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

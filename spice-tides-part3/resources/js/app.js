import Alpine from 'alpinejs';

Alpine.data('arStage', (spices) => ({
    spices,
    index: 0,
    busy: false,
    get spice() { return this.spices[this.index]; },
    select(i) {
        if (i === this.index) return;
        this.busy = true;
        this.index = i;
        setTimeout(() => (this.busy = false), 350);
    },
}));

Alpine.data('islandList', () => ({
    islands: [],
    busy: true,
    failed: false,
    init() { this.load(); },
    async load() {
        this.busy = true;
        this.failed = false;
        try {
            const res = await fetch('/api/v1/islands?per_page=50', { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            this.islands = (await res.json()).data.filter((i) => i.is_active).sort((a, b) => a.sequence - b.sequence);
        } catch {
            this.failed = true;
        } finally {
            this.busy = false;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

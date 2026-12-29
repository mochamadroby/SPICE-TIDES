import Alpine from 'alpinejs';

const d6 = () => 1 + Math.floor(Math.random() * 6);
const HAZARDS = { 1: 'Badai', 2: 'Bajak Laut', 3: 'Karang', 4: 'Ombak Besar', 6: 'Sisi Kosong' };

Alpine.data('voyage', () => ({
    islands: [], players: [], log: [], dice: [], at: 0, busy: true, failed: false, rolled: false, over: false,
    async init() {
        try {
            const res = await fetch('/api/v1/islands?per_page=50', { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            this.islands = (await res.json()).data.sort((a, b) => a.sequence - b.sequence);
            this.failed = this.islands.length < 2;
        } catch { this.failed = true; }
        this.busy = false;
        this.reset();
    },
    reset() {
        this.players = ['Kamu', 'Bot Bugis', 'Bot Ternate', 'Bot Banda'].map((name) => ({ name, score: 0, aboard: true }));
        this.log = ['Kapal siap berangkat dari Sunda Kelapa.'];
        this.over = false;
        this.newVoyage();
    },
    newVoyage() {
        this.at = 0; this.dice = []; this.rolled = false;
        this.players.forEach((p) => (p.aboard = true));
    },
    get hazards() { return new Set(this.dice.filter((v) => v < 5)).size; },
    roll() {
        const count = this.islands[this.at + 1].level;
        this.dice = Array.from({ length: count }, () => { let v = d6(); while (v === 5) v = d6(); return v; });
        this.rolled = true;
    },
    label: (v) => HAZARDS[v],
    collect(player) {
        const cards = this.islands[this.at].spice_cards;
        const card = cards[Math.floor(Math.random() * cards.length)];
        if (card) { player.score += card.points; this.note(`${player.name} mengambil ${card.name} (+${card.points}).`); }
        player.aboard = false;
    },
    note(text) { this.log.unshift(text); this.log = this.log.slice(0, 6); },
    decide(stay) {
        const [you, ...bots] = this.players;
        // Bots decide without seeing your choice: the riskier the leg, the likelier they leave.
        bots.filter((b) => b.aboard && Math.random() < this.hazards * 0.16 + this.at * 0.06).forEach((b) => this.collect(b));
        if (you.aboard && !stay) this.collect(you);
        const crew = this.players.filter((p) => p.aboard);
        if (!crew.length) return this.finish('Semua saudagar sudah turun.');
        if (Math.random() > 0.78 ** this.hazards) return this.finish('Kapal karam! Yang masih di kapal pulang tanpa rempah.');
        this.at++; this.rolled = false; this.dice = [];
        this.note(`Kapal tiba di ${this.islands[this.at].name}.`);
        if (this.at === this.islands.length - 1) { crew.forEach((p) => this.collect(p)); return this.finish('Pelayaran sampai tujuan.'); }
        // Once you have left the ship, the bots sail on by themselves.
        if (!you.aboard) { this.roll(); this.decide(false); }
    },
    finish(text) {
        this.note(text);
        this.over = this.players.some((p) => p.score >= 8);
        if (this.over) {
            const best = [...this.players].sort((a, b) => b.score - a.score)[0];
            this.note(`Permainan selesai. ${best.name} menang dengan ${best.score} poin.`);
            this.rolled = false;
        } else this.newVoyage();
    },
}));

Alpine.data('calculator', () => ({
    counts: { Pala: 3, Cengkeh: 1, Lada: 1, 'Kayu Manis': 0, Mutiara: 0 },
    points: 24,
    get bonus() {
        const values = Object.values(this.counts).map((v) => Math.max(0, Number(v) || 0));
        const same = values.reduce((sum, v) => sum + Math.floor(v / 3) * 3, 0);
        const kinds = values.filter(Boolean).length;
        return same + (kinds === 5 ? 10 : kinds >= 3 ? 4 : 0);
    },
    get total() { return (Number(this.points) || 0) + this.bonus; },
}));

Alpine.data('quiz', () => ({
    step: -1, answers: [],
    questions: [
        ['Kapal mulai goyang. Kamu…', [['Ambil alih kemudi', 'Nakhoda Tua'], ['Baca arah angin', 'Pawang Angin'], ['Siapkan jalan keluar', 'Penyelundup'], ['Amati wajah nakhoda', 'Mata-mata']]],
        ['Di pelabuhan, kamu paling suka…', [['Menawar harga', 'Juru Tawar'], ['Memilih rempah terbaik', 'Saudagar Bugis'], ['Mengatur jadwal kapal', 'Syahbandar'], ['Mencari cerita lama', 'Bajak Laut Insaf']]],
        ['Temanmu bilang kamu…', [['Bijak', 'Nakhoda Tua'], ['Lincah', 'Penyelundup'], ['Penuh selidik', 'Mata-mata'], ['Pandai bicara', 'Juru Tawar']]],
        ['Saat harus memutuskan…', [['Ikut firasat', 'Pawang Angin'], ['Ubah di detik terakhir', 'Syahbandar'], ['Hitung untungnya', 'Saudagar Bugis'], ['Nekat saja', 'Bajak Laut Insaf']]],
        ['Harta impianmu…', [['Laut yang tenang', 'Nakhoda Tua'], ['Gudang penuh rempah', 'Saudagar Bugis'], ['Semua rahasia', 'Mata-mata'], ['Hidup baru', 'Bajak Laut Insaf']]],
    ],
    pick(role) { this.answers[this.step] = role; this.step++; },
    get result() {
        const tally = this.answers.reduce((t, r) => ({ ...t, [r]: (t[r] ?? 0) + 1 }), {});
        return Object.keys(tally).sort((a, b) => tally[b] - tally[a])[0];
    },
}));

Alpine.data('leaderboard', () => ({
    rows: [], period: 'all', busy: true, failed: false,
    init() { this.load('all'); },
    async load(period) {
        this.period = period; this.busy = true; this.failed = false;
        try {
            const res = await fetch(`/api/v1/leaderboard?period=${period}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            this.rows = (await res.json()).data;
        } catch { this.failed = true; }
        this.busy = false;
    },
    get podium() { return [1, 0, 2].filter((i) => this.rows[i]).map((i) => ({ ...this.rows[i], rank: i + 1 })); },
}));

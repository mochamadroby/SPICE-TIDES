<?php

namespace Database\Seeders;

use App\Models\GameSession;
use App\Models\Island;
use App\Models\RoleCard;
use App\Models\ShipCard;
use App\Models\SpiceCard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Content from the rulebook. Replaces islands, spice cards and ship cards.
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            GameSession::query()->delete();
            SpiceCard::query()->delete();
            Island::query()->delete();
            ShipCard::query()->delete();

            // name, dice, [pala, cengkeh, lada, kayu_manis, mutiara], description
            $islands = [
                ['Sunda Kelapa', 0, [2, 1, 1, 1, 2], 'Pelabuhan awal setiap pelayaran.'],
                ['Makassar', 1, [3, 2, 2, 2, 3], 'Bandar para pelaut Bugis.'],
                ['Ternate', 2, [3, 3, 3, 4, 4], 'Pulau gunung api yang dikelilingi kebun cengkeh.'],
                ['Tidore', 2, [4, 4, 4, 5, 5], 'Kesultanan rempah di seberang Ternate.'],
                ['Ambon', 3, [6, 5, 5, 6, 7], 'Pusat perdagangan cengkeh Maluku.'],
                ['Banda Neira', 3, [6, 6, 7, 7, 8], 'Tanah asal pala.'],
                ['Raja Ampat', 4, [8, 9, 9, 10, 8], 'Gugusan karang dan laguna mutiara.'],
                ['Pulau Emas', 4, [11, 12, 13, 15, 10], 'Tujuan terjauh dengan harta paling berharga.'],
            ];
            $spices = ['pala' => 'Pala', 'cengkeh' => 'Cengkeh', 'lada' => 'Lada', 'kayu_manis' => 'Kayu Manis', 'mutiara' => 'Mutiara'];

            foreach ($islands as $i => [$name, $dice, $values, $description]) {
                $island = Island::create([
                    'name' => $name, 'slug' => Str::slug($name), 'sequence' => $i + 1,
                    'level' => $dice, 'description' => $description,
                ]);

                foreach (array_keys($spices) as $k => $type) {
                    SpiceCard::create([
                        'island_id' => $island->id, 'code' => strtoupper('SP-'.($i + 1)."-{$type}"),
                        'name' => $spices[$type], 'type' => $type, 'points' => $values[$k], 'quantity' => 2,
                    ]);
                }
            }

            $cards = [
                ['Layar Cadangan', 'gear_dek1', 'Melawan Badai', 12],
                ['Meriam Haluan', 'gear_dek2', 'Melawan Bajak Laut', 12],
                ['Kemudi Teguh', 'gear_dek3', 'Melawan Karang', 12],
                ['Dayung Pinisi', 'gear_dek4', 'Melawan Ombak Besar', 12],
                ['Kompas Emas', 'gear_dek5', 'Melawan rintangan apa pun', 4],
                ['Ombak Kiriman', 'special', 'Fase 2, saudagar: tambah 1 dadu rintangan dan lempar sekarang.', 6],
                ['Teropong', 'special', 'Fase 2, saudagar: lihat 3 kartu acak di tangan nakhoda.', 4],
                ['Putar Haluan', 'special', 'Fase 5, nakhoda: lempar ulang semua dadu, sekali per pulau.', 4],
                ['Angin Buritan', 'special', 'Fase 5, nakhoda: kapal maju tanpa melawan rintangan.', 3],
                ['Sekoci', 'special', 'Saat karam, saudagar: tetap ambil 1 rempah pulau keberangkatan.', 4],
            ];

            foreach ($cards as $i => [$name, $category, $effect, $quantity]) {
                ShipCard::create(['code' => sprintf('SH-%02d', $i + 1), 'name' => $name, 'category' => $category, 'effect' => $effect, 'quantity' => $quantity]);
            }

            // code, sort, name, timing, skill, quote
            $roles = [
                ['RL-05', 1, 'Nakhoda Tua', 'Saat jadi nakhoda', 'Ubah 1 dadu menjadi Sisi Kosong.', 'Laut tak pernah marah pada yang mengenalnya.'],
                ['RL-04', 2, 'Pawang Angin', 'Saat jadi saudagar', 'Lempar ulang 1 dadu mana pun.', 'Angin selalu berbisik. Hanya sedikit yang mau mendengar.'],
                ['RL-01', 3, 'Syahbandar', 'Setelah keputusan dibuka', 'Ganti keputusanmu sendiri.', 'Di pelabuhanku, kata terakhir selalu milikku.'],
                ['RL-06', 4, 'Mata-mata', 'Fase 2', 'Lihat seluruh kartu di tangan nakhoda.', 'Aku tak pernah bertanya. Aku hanya melihat.'],
                ['RL-02', 5, 'Saudagar Bugis', 'Saat turun di pulau', 'Ambil 2 rempah, simpan 1.', 'Pedagang yang baik tahu mana yang layak dibawa pulang.'],
                ['RL-03', 6, 'Penyelundup', 'Saat kapal karam', 'Tetap ambil 1 rempah pulau keberangkatan.', 'Kapal boleh tenggelam. Barangku tidak.'],
                ['RL-07', 7, 'Juru Tawar', 'Di luar Fase 5', 'Tukar 1 rempahmu dengan rempah pemain lain.', 'Semua bisa ditawar, asal tahu caranya.'],
                ['RL-08', 8, 'Bajak Laut Insaf', 'Di luar Fase 5', 'Curi 1 kartu perlengkapan acak.', 'Aku sudah berhenti merampok… hampir.'],
            ];

            foreach ($roles as [$code, $sort, $name, $timing, $ability, $description]) {
                RoleCard::updateOrCreate(['code' => $code], compact('sort', 'name', 'timing', 'ability', 'description'));
            }
        });
    }
}

<?php

namespace Database\Seeders;

use App\Enums\SpiceType;
use App\Models\Island;
use App\Models\SpiceCard;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;

class SpiceCardSeeder extends Seeder
{
    public function run(): void
    {
        $info = [
            'pala' => ['Pala', 3, 'Rempah asli Kepulauan Banda.', 'Satu buah pala menghasilkan dua rempah: biji pala dan fuli.'],
            'cengkeh' => ['Cengkeh', 3, 'Rempah khas Maluku.', 'Cengkeh adalah kuncup bunga yang dikeringkan.'],
            'lada' => ['Lada', 2, 'Komoditas penting perdagangan Banten dan Lampung.', 'Lada hitam dan putih berasal dari tanaman yang sama.'],
            'kayu_manis' => ['Kayu Manis', 2, 'Kulit kayu beraroma hangat.', 'Kulitnya menggulung sendiri saat dikeringkan.'],
            'mutiara' => ['Mutiara', 5, 'Harta laut bernilai tinggi.', 'Mutiara terbentuk di dalam tiram.'],
        ];

        $distribution = [
            'sunda-kelapa' => ['lada'],
            'mentari' => ['kayu_manis'],
            'gunung-api' => ['pala'],
            'rempah' => ['cengkeh', 'pala'],
            'perak' => ['lada', 'kayu_manis'],
            'tanjung-karang' => ['mutiara'],
            'batavia' => ['cengkeh'],
            'pulau-emas' => ['mutiara'],
        ];

        foreach ($distribution as $slug => $types) {
            $island = Island::where('slug', $slug)->firstOrFail();

            foreach ($types as $type) {
                [$name, $points, $description, $funFact] = $info[$type];
                $model = "models/{$type}.glb";

                SpiceCard::firstOrCreate(['code' => strtoupper("SP-{$island->sequence}-{$type}")], [
                    'island_id' => $island->id,
                    'name' => $name,
                    'type' => SpiceType::from($type),
                    'points' => $points,
                    'quantity' => 4,
                    'description' => $description,
                    'fun_fact' => $funFact,
                    'model_path' => Storage::disk('public')->exists($model) ? $model : null,
                ]);
            }
        }
    }
}

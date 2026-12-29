<?php

namespace Database\Seeders;

use App\Models\Island;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class IslandSeeder extends Seeder
{
    public function run(): void
    {
        // [name, level, map_x %, map_y %, description]
        $islands = [
            ['Sunda Kelapa', 1, 10, 70, 'Pelabuhan awal tempat para pelaut memulai pelayaran.'],
            ['Mentari', 1, 22, 45, 'Pulau tempat matahari terbit menyambut kapal dagang.'],
            ['Gunung Api', 1, 34, 66, 'Tanah vulkanik yang subur di kaki gunung berapi.'],
            ['Rempah', 2, 46, 36, 'Kebun rempah yang menjadi incaran para saudagar.'],
            ['Perak', 2, 57, 62, 'Bandar dagang yang ramai oleh koin perak.'],
            ['Tanjung Karang', 2, 68, 40, 'Perairan berkarang yang menyimpan mutiara.'],
            ['Batavia', 3, 79, 68, 'Kota benteng, pusat perdagangan Nusantara.'],
            ['Pulau Emas', 3, 90, 30, 'Tujuan akhir pelayaran SPICE TIDES.'],
        ];

        foreach ($islands as $i => [$name, $level, $x, $y, $description]) {
            $slug = Str::slug($name);
            $model = "models/{$slug}.glb";

            Island::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'sequence' => $i + 1,
                'level' => $level,
                'map_x' => $x,
                'map_y' => $y,
                'description' => $description,
                'model_path' => Storage::disk('public')->exists($model) ? $model : null,
            ]);
        }
    }
}

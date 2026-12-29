<?php

namespace Database\Seeders;

use App\Models\ShipCard;
use Illuminate\Database\Seeder;

class ShipCardSeeder extends Seeder
{
    public function run(): void
    {
        $cards = [
            ['SH-D1', 'Layar Tambahan', 'gear_dek1', 'Maju satu pulau ekstra.', 3],
            ['SH-D2', 'Palka Luas', 'gear_dek2', 'Simpan dua kartu rempah tambahan.', 3],
            ['SH-D3', 'Jangkar Besi', 'gear_dek3', 'Tahan efek badai satu kali.', 2],
            ['SH-D4', 'Kompas Kuningan', 'gear_dek4', 'Pilih ulang arah pelayaran.', 2],
            ['SH-D5', 'Meriam Haluan', 'gear_dek5', 'Gagalkan satu serangan bajak laut.', 4],
            ['SH-SP', 'Angin Muson', 'special', 'Ambil satu giliran tambahan.', 5],
        ];

        foreach ($cards as [$code, $name, $category, $effect, $cost]) {
            ShipCard::firstOrCreate(['code' => $code], compact('name', 'category', 'effect', 'cost') + ['quantity' => 2]);
        }
    }
}

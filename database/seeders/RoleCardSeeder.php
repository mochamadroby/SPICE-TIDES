<?php

namespace Database\Seeders;

use App\Models\RoleCard;
use Illuminate\Database\Seeder;

class RoleCardSeeder extends Seeder
{
    public function run(): void
    {
        RoleCard::whereIn('code', ['RL-NKD', 'RL-SDG', 'RL-JMD', 'RL-JPT', 'RL-TES'])->delete();

        $names = ['Syahbandar', 'Saudagar Bugis', 'Penyelundup', 'Pawang Angin', 'Nakhoda Tua', 'Mata-Mata', 'Juru Tawar', 'Bajak Laut Insaf'];

        foreach ($names as $i => $name) {
            RoleCard::firstOrCreate(['code' => sprintf('RL-%02d', $i + 1)], [
                'name' => $name,
                'ability' => 'Kemampuan belum diisi.',
                'target_index' => $i,
            ]);
        }
    }
}

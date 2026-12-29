<?php

namespace Database\Seeders;

use App\Models\RoleCard;
use Illuminate\Database\Seeder;

class RoleCardSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['RL-NKD', 'Nakhoda', 'Sekali per permainan, pindah dua pulau.'],
            ['RL-SDG', 'Saudagar', 'Dapat +1 poin setiap menjual rempah.'],
            ['RL-JMD', 'Juru Mudi', 'Abaikan satu efek cuaca buruk.'],
            ['RL-JPT', 'Juru Peta', 'Intip satu kartu sebelum mengambil.'],
        ];

        foreach ($roles as [$code, $name, $ability]) {
            RoleCard::firstOrCreate(['code' => $code], compact('name', 'ability'));
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\RoleCard;
use Illuminate\Database\Seeder;

class RoleTipsSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            'RL-05' => "Simpan kemampuan untuk pulau dengan 3–4 dadu.\nPakai pada dadu yang tidak bisa kamu lawan.\nRahasiakan peranmu agar saudagar lain berani tetap di kapal.",
            'RL-04' => "Lempar ulang rintangan yang kamu yakin tidak dimiliki nakhoda.\nSimpan untuk pulau bernilai tinggi.",
            'RL-01' => "Perhatikan keputusan saudagar lain sebelum mengganti pilihanmu.\nPakai saat risikonya berubah.",
            'RL-06' => "Gunakan sebelum keputusan penting.\nKamu boleh membuat saudagar lain ragu.",
            'RL-02' => "Pakai di pulau jauh yang nilai rempahnya besar.\nPilih rempah yang membantu bonus koleksi.",
            'RL-03' => "Kemampuan ini pengaman saat kamu nekat bertahan.\nSimpan untuk pelayaran ke pulau jauh.",
            'RL-07' => "Tukar rempah bernilai kecil yang tidak kamu butuhkan.\nIncar jenis yang melengkapi bonus.",
            'RL-08' => "Curi sebelum pemain lain menjadi nakhoda.\nKartu perlengkapan tambahan berguna saat giliranmu.",
        ];

        foreach ($tips as $code => $text) {
            RoleCard::where('code', $code)->whereNull('tips')->update(['tips' => $text]);
        }
    }
}

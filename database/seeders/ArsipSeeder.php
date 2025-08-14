<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Arsip;

class ArsipSeeder extends Seeder
{
    public function run(): void
    {
        Arsip::create([
            'no_arsip' => '1',
            'id_rak'   => '1',
            'peg_nip'  => '197408221996031002',
            'peg_nama' => 'AGUS PRAYADI',
        ]);

        Arsip::create([
            'no_arsip' => '1',
            'id_rak'   => '2',
            'peg_nip'  => '197408182002121006',
            'peg_nama' => 'AGUS SURYADIN',
        ]);
    }
}

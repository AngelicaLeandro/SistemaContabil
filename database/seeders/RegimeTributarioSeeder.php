<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegimeTributarioSeeder extends Seeder
{
    public function run(): void
    {
        $regimes = [
            'Simples Nacional',
            'Lucro Presumido',
            'Lucro Real',
        ];

        foreach ($regimes as $descricao) {
            DB::table('regime_tributario')->updateOrInsert(
                ['descricao' => $descricao],
                ['descricao' => $descricao]
            );
        }
    }
}

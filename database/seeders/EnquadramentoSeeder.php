<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnquadramentoSeeder extends Seeder
{
    public function run(): void
    {
        $enquadramentos = [
            'MEI',
            'ME',
            'EPP',
        ];

        foreach ($enquadramentos as $descricao) {
            DB::table('enquadramento')->updateOrInsert(
                ['descricao' => $descricao],
                ['descricao' => $descricao]
            );
        }
    }
}

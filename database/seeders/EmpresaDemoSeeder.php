<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\Enquadramento;
use App\Models\RegimeTributario;
use App\Models\TributacaoEmpresa;
use App\Models\Uf;
use Illuminate\Database\Seeder;

/**
 * Seeder opcional de demonstração com empresas fictícias
 * baseadas no arquivo sistema_previa.html.
 *
 * Execute com: php artisan db:seed --class=EmpresaDemoSeeder
 */
class EmpresaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UfSeeder::class,
            RegimeTributarioSeeder::class,
            EnquadramentoSeeder::class,
        ]);

        $ufPe = Uf::where('sigla', 'PE')->firstOrFail();
        $ufBa = Uf::where('sigla', 'BA')->firstOrFail();

        $simples = RegimeTributario::where('descricao', 'Simples Nacional')->firstOrFail();
        $presumido = RegimeTributario::where('descricao', 'Lucro Presumido')->firstOrFail();
        $real = RegimeTributario::where('descricao', 'Lucro Real')->firstOrFail();

        $me = Enquadramento::where('descricao', 'ME')->firstOrFail();
        $epp = Enquadramento::where('descricao', 'EPP')->firstOrFail();

        $petrolina = Empresa::updateOrCreate(
            ['cnpj' => '12.345.678/0001-95'],
            [
                'razao_social' => 'Petrolina Alimentos Ltda',
                'ie' => '0345678-12',
                'id_uf' => $ufPe->id_uf,
                'ultimo_acesso' => now()->subMinutes(12),
            ]
        );

        TributacaoEmpresa::updateOrCreate(
            ['id_empresa' => $petrolina->id_empresa, 'data_inicio' => '2024-01-01'],
            ['id_regime' => $simples->id_regime, 'id_enquadramento' => $me->id_enquadramento, 'data_fim' => '2025-12-31']
        );
        TributacaoEmpresa::updateOrCreate(
            ['id_empresa' => $petrolina->id_empresa, 'data_inicio' => '2026-01-01'],
            ['id_regime' => $simples->id_regime, 'id_enquadramento' => $epp->id_enquadramento, 'data_fim' => null]
        );

        $vale = Empresa::updateOrCreate(
            ['cnpj' => '23.456.789/0001-95'],
            [
                'razao_social' => 'Distribuidora Vale do São Francisco',
                'ie' => '0987654-33',
                'id_uf' => $ufPe->id_uf,
                'ultimo_acesso' => now()->subHours(2),
            ]
        );

        TributacaoEmpresa::updateOrCreate(
            ['id_empresa' => $vale->id_empresa, 'data_inicio' => '2025-01-01'],
            ['id_regime' => $presumido->id_regime, 'id_enquadramento' => null, 'data_fim' => null]
        );

        $juazeiro = Empresa::updateOrCreate(
            ['cnpj' => '34.567.890/0001-30'],
            [
                'razao_social' => 'Comercial Juazeiro Frutas S/A',
                'ie' => '1122334-00',
                'id_uf' => $ufBa->id_uf,
                'ultimo_acesso' => now()->subDay(),
            ]
        );

        TributacaoEmpresa::updateOrCreate(
            ['id_empresa' => $juazeiro->id_empresa, 'data_inicio' => '2025-06-01'],
            ['id_regime' => $real->id_regime, 'id_enquadramento' => null, 'data_fim' => null]
        );
    }
}

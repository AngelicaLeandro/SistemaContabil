<?php

namespace App\Support;

use App\Models\Empresa;

/**
 * Dados fictícios/demonstrativos para o Hub e o Dashboard Fiscal,
 * baseados em sistema_previa.html.
 *
 * As entidades NOTA_FISCAL, ITEM_NOTA, ANALISE_FISCAL e RESULTADO_CALCULO
 * serão implementadas em etapas futuras do projeto.
 */
class DashboardMockData
{
    public static function resumoGlobal(): array
    {
        return [
            'pendencias' => 4,
            'devolucoes' => 3,
        ];
    }

    public static function resumoEmpresa(Empresa $empresa): array
    {
        $hash = abs(crc32($empresa->cnpj));
        $presets = [
            ['dae_mes' => 4820.510, 'notas' => 38, 'pendencias' => 3, 'devolucoes' => 1],
            ['dae_mes' => 12450.000, 'notas' => 64, 'pendencias' => 1, 'devolucoes' => 2],
            ['dae_mes' => 7315.420, 'notas' => 27, 'pendencias' => 0, 'devolucoes' => 0],
        ];

        if ($empresa->cnpj === '12.345.678/0001-95') {
            return $presets[0];
        }

        if ($empresa->cnpj === '23.456.789/0001-95') {
            return $presets[1];
        }

        return $presets[$hash % count($presets)];
    }

    public static function analisesEmpresa(Empresa $empresa): array
    {
        $uf = $empresa->uf?->sigla ?? 'PE';

        if ($empresa->cnpj === '23.456.789/0001-95') {
            return [
                [
                    'id' => 201,
                    'competencia' => '12/2026',
                    'data' => '16/12/2026',
                    'fornecedor' => 'Cervejaria Nordeste S/A (CE)',
                    'nota' => 'NF-e 110.340',
                    'finalidade' => 'Revenda',
                    'sub_finalidade' => null,
                    'primeiro_calculo' => 8450.000,
                    'ultimo_calculo' => 8450.000,
                    'status' => 'Concluída',
                    'total_nota' => 38900.00,
                    'itens_count' => 1,
                    'resumo_regra' => 'Lucro Presumido com ST + Pauta (MVA 35,00%)',
                ],
                [
                    'id' => 202,
                    'competencia' => '12/2026',
                    'data' => '18/12/2026',
                    'fornecedor' => 'Laticínios & Grãos do Sul Ltda (PR)',
                    'nota' => 'NF-e 112.890',
                    'finalidade' => 'Revenda',
                    'sub_finalidade' => null,
                    'primeiro_calculo' => 1924.850,
                    'ultimo_calculo' => 1924.850,
                    'status' => 'Concluída',
                    'total_nota' => 5626.75,
                    'itens_count' => 4,
                    'resumo_regra' => 'Lucro Presumido Normal / Leite / Pauta Arroz',
                ],
                [
                    'id' => 203,
                    'competencia' => '11/2026',
                    'data' => '24/11/2026',
                    'fornecedor' => 'Embalagens Vale Ltda (BA)',
                    'nota' => 'NF-e 098.410',
                    'finalidade' => 'Uso e Consumo',
                    'sub_finalidade' => null,
                    'primeiro_calculo' => 2075.150,
                    'ultimo_calculo' => 2075.150,
                    'status' => 'Pendente',
                    'total_nota' => 14200.00,
                    'itens_count' => 2,
                    'resumo_regra' => 'Uso e Consumo — DIFAL por dentro (Apostila 4.2)',
                ],
            ];
        }

        return [
            [
                'id' => 101,
                'competencia' => '12/2026',
                'data' => '14/12/2026',
                'fornecedor' => 'Distribuidora Bahia Norte Ltda (BA)',
                'nota' => 'NF-e 004.512',
                'finalidade' => 'Revenda',
                'sub_finalidade' => null,
                'primeiro_calculo' => 2040.215,
                'ultimo_calculo' => 1820.005,
                'status' => 'Com Devolução',
                'total_nota' => 13820.90,
                'itens_count' => 3,
                'resumo_regra' => "Simples Nacional ST (BA → {$uf}) + Abatimento NF-e 004.599",
            ],
            [
                'id' => 102,
                'competencia' => '12/2026',
                'data' => '10/12/2026',
                'fornecedor' => 'Indústria São Francisco S/A (SP)',
                'nota' => 'NF-e 089.201',
                'finalidade' => 'Revenda',
                'sub_finalidade' => null,
                'primeiro_calculo' => 2150.300,
                'ultimo_calculo' => 2150.300,
                'status' => 'Concluída',
                'total_nota' => 10500.00,
                'itens_count' => 1,
                'resumo_regra' => 'Simples Nacional com ST — Origem Importado (4,00%)',
            ],
            [
                'id' => 103,
                'competencia' => '12/2026',
                'data' => '16/12/2026',
                'fornecedor' => "Atacadão Cesta & Saúde Ltda ({$uf})",
                'nota' => 'NF-e 091.104',
                'finalidade' => 'Revenda',
                'sub_finalidade' => null,
                'primeiro_calculo' => 396.245,
                'ultimo_calculo' => 396.245,
                'status' => 'Pendente',
                'total_nota' => 1814.14,
                'itens_count' => 3,
                'resumo_regra' => 'Cesta Básica / Normal / Informática ST (Lei 15.946/16)',
            ],
            [
                'id' => 104,
                'competencia' => '11/2026',
                'data' => '18/11/2026',
                'fornecedor' => 'Equipamentos Industriais Sul S/A (SC)',
                'nota' => 'NF-e 055.902',
                'finalidade' => 'Ativo Imobilizado',
                'sub_finalidade' => 'Convênio 52/91',
                'primeiro_calculo' => 171.894,
                'ultimo_calculo' => 171.894,
                'status' => 'Concluída',
                'total_nota' => 3936.66,
                'itens_count' => 1,
                'resumo_regra' => 'Ativo Imobilizado — Convênio ICMS 52/91',
            ],
        ];
    }

    public static function filtrarAnalises(array $analises, ?string $competencia, ?string $finalidade, ?string $status): array
    {
        return array_values(array_filter($analises, function (array $analise) use ($competencia, $finalidade, $status) {
            $okComp = empty($competencia) || $competencia === 'Todas' || $analise['competencia'] === $competencia;
            $okFin = empty($finalidade) || $finalidade === 'Todas' || $analise['finalidade'] === $finalidade;
            $okStatus = empty($status) || $status === 'Todos' || $analise['status'] === $status;

            return $okComp && $okFin && $okStatus;
        }));
    }

    public static function competenciasDisponiveis(array $analises): array
    {
        $competencias = array_values(array_unique(array_column($analises, 'competencia')));
        rsort($competencias);

        return $competencias;
    }
}

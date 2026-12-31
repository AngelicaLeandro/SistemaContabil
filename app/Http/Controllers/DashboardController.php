<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Support\DashboardMockData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request, Empresa $empresa): View
    {
        $empresa->load([
            'uf',
            'tributacaoAtual.regime',
            'tributacaoAtual.enquadramento',
            'tributacoes.regime',
            'tributacoes.enquadramento',
        ]);

        $empresa->registrarAcesso();
        session(['empresa_selecionada_id' => $empresa->id_empresa]);

        $kpis = DashboardMockData::resumoEmpresa($empresa);
        $todasAnalises = DashboardMockData::analisesEmpresa($empresa);
        $competencias = DashboardMockData::competenciasDisponiveis($todasAnalises);

        $competencia = (string) $request->query('competencia', 'Todas');
        $finalidade = (string) $request->query('finalidade', 'Todas');
        $status = (string) $request->query('status', 'Todos');

        $analises = DashboardMockData::filtrarAnalises($todasAnalises, $competencia, $finalidade, $status);

        return view('dashboard.show', [
            'empresa' => $empresa,
            'kpis' => $kpis,
            'analises' => $analises,
            'competencias' => $competencias,
            'filtros' => [
                'competencia' => $competencia,
                'finalidade' => $finalidade,
                'status' => $status,
            ],
        ]);
    }
}

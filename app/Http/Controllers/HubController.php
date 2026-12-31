<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Support\DashboardMockData;
use Illuminate\View\View;

class HubController extends Controller
{
    public function index(): View
    {
        $totalEmpresas = Empresa::count();

        $recentes = Empresa::with(['uf', 'tributacaoAtual.regime', 'tributacaoAtual.enquadramento', 'tributacoes.regime', 'tributacoes.enquadramento'])
            ->orderByDesc('ultimo_acesso')
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get()
            ->map(function (Empresa $empresa) {
                $empresa->setAttribute('mock_kpis', DashboardMockData::resumoEmpresa($empresa));

                return $empresa;
            });

        $resumoGlobal = DashboardMockData::resumoGlobal();

        return view('hub.index', [
            'totalEmpresas' => $totalEmpresas,
            'recentes' => $recentes,
            'resumoGlobal' => $resumoGlobal,
        ]);
    }
}

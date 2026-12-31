<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;
use App\Models\Empresa;
use App\Models\Enquadramento;
use App\Models\RegimeTributario;
use App\Models\TributacaoEmpresa;
use App\Models\Uf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmpresaController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('q', ''));
        $ufId = $request->query('id_uf');
        $regimeId = $request->query('id_regime');

        $empresas = Empresa::with(['uf', 'tributacaoAtual.regime', 'tributacaoAtual.enquadramento', 'tributacoes.regime', 'tributacoes.enquadramento'])
            ->when($busca !== '', function ($query) use ($busca) {
                $digits = preg_replace('/\D+/', '', $busca);
                $query->where(function ($sub) use ($busca, $digits) {
                    $sub->where('razao_social', 'like', "%{$busca}%")
                        ->orWhere('cnpj', 'like', "%{$busca}%")
                        ->orWhereHas('uf', fn ($u) => $u->where('sigla', 'like', "%{$busca}%"));

                    if ($digits !== '') {
                        $sub->orWhereRaw("REPLACE(REPLACE(REPLACE(cnpj, '.', ''), '/', ''), '-', '') LIKE ?", ["%{$digits}%"]);
                    }
                });
            })
            ->when(! empty($ufId), fn ($query) => $query->where('id_uf', $ufId))
            ->when(! empty($regimeId), function ($query) use ($regimeId) {
                $hoje = now()->toDateString();
                $query->whereHas('tributacoes', function ($sub) use ($regimeId, $hoje) {
                    $sub->where('id_regime', $regimeId)
                        ->whereDate('data_inicio', '<=', $hoje)
                        ->where(function ($dateQuery) use ($hoje) {
                            $dateQuery->whereNull('data_fim')
                                ->orWhereDate('data_fim', '>=', $hoje);
                        });
                });
            })
            ->orderBy('razao_social')
            ->paginate(10)
            ->withQueryString();

        return view('empresas.index', [
            'empresas' => $empresas,
            'ufs' => Uf::orderBy('sigla')->get(),
            'regimes' => RegimeTributario::orderBy('id_regime')->get(),
            'filtros' => [
                'q' => $busca,
                'id_uf' => $ufId,
                'id_regime' => $regimeId,
            ],
        ]);
    }

    public function buscar(Request $request): JsonResponse
    {
        $busca = trim((string) $request->query('q', ''));
        $digits = preg_replace('/\D+/', '', $busca);

        $empresas = Empresa::with(['uf', 'tributacaoAtual.regime', 'tributacaoAtual.enquadramento', 'tributacoes.regime', 'tributacoes.enquadramento'])
            ->when($busca !== '', function ($query) use ($busca, $digits) {
                $query->where(function ($sub) use ($busca, $digits) {
                    $sub->where('razao_social', 'like', "%{$busca}%")
                        ->orWhere('cnpj', 'like', "%{$busca}%")
                        ->orWhereHas('uf', fn ($u) => $u->where('sigla', 'like', "%{$busca}%"));

                    if ($digits !== '') {
                        $sub->orWhereRaw("REPLACE(REPLACE(REPLACE(cnpj, '.', ''), '/', ''), '-', '') LIKE ?", ["%{$digits}%"]);
                    }
                });
            })
            ->orderByDesc('ultimo_acesso')
            ->orderBy('razao_social')
            ->limit(25)
            ->get()
            ->map(fn (Empresa $empresa) => [
                'id_empresa' => $empresa->id_empresa,
                'razao_social' => $empresa->razao_social,
                'cnpj' => $empresa->cnpj,
                'uf' => $empresa->uf?->sigla ?? '—',
                'regime' => $empresa->regime_atual_label,
                'selecionar_url' => route('empresas.selecionar', $empresa),
                'dashboard_url' => route('dashboard.show', $empresa),
            ]);

        return response()->json(['data' => $empresas]);
    }

    public function create(): View
    {
        return view('empresas.create', [
            'ufs' => Uf::orderBy('sigla')->get(),
            'regimes' => RegimeTributario::orderBy('id_regime')->get(),
            'enquadramentos' => Enquadramento::orderBy('id_enquadramento')->get(),
        ]);
    }

    public function store(StoreEmpresaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $empresa = DB::transaction(function () use ($data) {
            $empresa = Empresa::create([
                'razao_social' => $data['razao_social'],
                'cnpj' => $data['cnpj'],
                'ie' => $data['ie'],
                'id_uf' => $data['id_uf'],
                'ultimo_acesso' => now(),
            ]);

            $regime = RegimeTributario::findOrFail($data['id_regime']);
            $idEnquadramento = $regime->isSimplesNacional() ? $data['id_enquadramento'] : null;

            TributacaoEmpresa::create([
                'id_empresa' => $empresa->id_empresa,
                'id_regime' => $regime->id_regime,
                'id_enquadramento' => $idEnquadramento,
                'data_inicio' => $data['data_inicio'],
                'data_fim' => $data['data_fim'],
            ]);

            return $empresa;
        });

        session(['empresa_selecionada_id' => $empresa->id_empresa]);

        return redirect()
            ->route('dashboard.show', $empresa)
            ->with('success', "Empresa \"{$empresa->razao_social}\" cadastrada com sucesso!");
    }

    public function edit(Empresa $empresa): View
    {
        $empresa->load([
            'uf',
            'tributacaoAtual.regime',
            'tributacaoAtual.enquadramento',
            'tributacoes.regime',
            'tributacoes.enquadramento',
        ]);

        return view('empresas.edit', [
            'empresa' => $empresa,
            'ufs' => Uf::orderBy('sigla')->get(),
            'regimes' => RegimeTributario::orderBy('id_regime')->get(),
            'enquadramentos' => Enquadramento::orderBy('id_enquadramento')->get(),
        ]);
    }

    public function update(UpdateEmpresaRequest $request, Empresa $empresa): RedirectResponse
    {
        $empresa->update($request->validated());

        return redirect()
            ->route('empresas.edit', ['empresa' => $empresa, 'tab' => 'dados'])
            ->with('success', 'Dados cadastrais da empresa atualizados com sucesso!');
    }

    public function confirmDelete(Empresa $empresa): View
    {
        $empresa->load(['uf', 'tributacoes.regime', 'tributacoes.enquadramento']);

        return view('empresas.delete', [
            'empresa' => $empresa,
        ]);
    }

    public function destroy(Empresa $empresa): RedirectResponse
    {
        $nome = $empresa->razao_social;

        if ((int) session('empresa_selecionada_id') === $empresa->id_empresa) {
            session()->forget('empresa_selecionada_id');
        }

        $empresa->delete();

        return redirect()
            ->route('empresas.index')
            ->with('success', "Empresa \"{$nome}\" excluída definitivamente.");
    }

    public function selecionar(Empresa $empresa): RedirectResponse
    {
        $empresa->registrarAcesso();
        session(['empresa_selecionada_id' => $empresa->id_empresa]);

        return redirect()->route('dashboard.show', $empresa);
    }
}

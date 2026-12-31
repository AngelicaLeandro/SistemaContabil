<?php

namespace App\Http\Controllers;

use App\Http\Requests\TributacaoEmpresaRequest;
use App\Models\Empresa;
use App\Models\RegimeTributario;
use App\Models\TributacaoEmpresa;
use Illuminate\Http\RedirectResponse;

class TributacaoEmpresaController extends Controller
{
    public function store(TributacaoEmpresaRequest $request, Empresa $empresa): RedirectResponse
    {
        $data = $request->validated();
        $regime = RegimeTributario::findOrFail($data['id_regime']);

        $empresa->tributacoes()->create([
            'id_regime' => $regime->id_regime,
            'id_enquadramento' => $regime->isSimplesNacional() ? $data['id_enquadramento'] : null,
            'data_inicio' => $data['data_inicio'],
            'data_fim' => $data['data_fim'],
        ]);

        return redirect()
            ->route('empresas.edit', ['empresa' => $empresa, 'tab' => 'tributacao'])
            ->with('success', 'Novo período de tributação adicionado ao histórico da empresa!');
    }

    public function update(
        TributacaoEmpresaRequest $request,
        Empresa $empresa,
        TributacaoEmpresa $tributacao
    ): RedirectResponse {
        abort_unless($tributacao->id_empresa === $empresa->id_empresa, 404);

        $data = $request->validated();
        $regime = RegimeTributario::findOrFail($data['id_regime']);

        $tributacao->update([
            'id_regime' => $regime->id_regime,
            'id_enquadramento' => $regime->isSimplesNacional() ? $data['id_enquadramento'] : null,
            'data_inicio' => $data['data_inicio'],
            'data_fim' => $data['data_fim'],
        ]);

        return redirect()
            ->route('empresas.edit', ['empresa' => $empresa, 'tab' => 'tributacao'])
            ->with('success', 'Período de tributação atualizado com sucesso!');
    }

    public function destroy(Empresa $empresa, TributacaoEmpresa $tributacao): RedirectResponse
    {
        abort_unless($tributacao->id_empresa === $empresa->id_empresa, 404);

        if ($empresa->tributacoes()->count() <= 1) {
            return redirect()
                ->route('empresas.edit', ['empresa' => $empresa, 'tab' => 'tributacao'])
                ->with('error', 'A empresa precisa manter pelo menos um registro no histórico tributário.');
        }

        $tributacao->delete();

        return redirect()
            ->route('empresas.edit', ['empresa' => $empresa, 'tab' => 'tributacao'])
            ->with('success', 'Registro do histórico tributário removido.');
    }
}

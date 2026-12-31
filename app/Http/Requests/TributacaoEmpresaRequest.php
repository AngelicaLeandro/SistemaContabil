<?php

namespace App\Http\Requests;

use App\Models\Empresa;
use App\Models\RegimeTributario;
use App\Models\TributacaoEmpresa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TributacaoEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'data_fim' => ($df = trim((string) $this->input('data_fim'))) !== '' ? $df : null,
            'id_enquadramento' => ($enq = trim((string) $this->input('id_enquadramento'))) !== '' ? $enq : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'id_regime' => ['required', 'integer', 'exists:regime_tributario,id_regime'],
            'id_enquadramento' => ['nullable', 'integer', 'exists:enquadramento,id_enquadramento'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('id_regime') || $validator->errors()->has('data_inicio') || $validator->errors()->has('data_fim')) {
                return;
            }

            $regime = RegimeTributario::find($this->input('id_regime'));
            if ($regime && $regime->isSimplesNacional() && empty($this->input('id_enquadramento'))) {
                $validator->errors()->add(
                    'id_enquadramento',
                    'Para o regime Simples Nacional, o enquadramento (MEI, ME ou EPP) é obrigatório.'
                );
            }

            $empresa = $this->route('empresa');
            $empresaId = $empresa instanceof Empresa ? $empresa->id_empresa : (int) $empresa;

            $tributacao = $this->route('tributacao');
            $ignoreId = $tributacao instanceof TributacaoEmpresa ? $tributacao->id_tributacao_empresa : null;

            if (TributacaoEmpresa::hasOverlap(
                $empresaId,
                (string) $this->input('data_inicio'),
                $this->input('data_fim'),
                $ignoreId
            )) {
                $validator->errors()->add(
                    'data_inicio',
                    'Já existe uma tributação cadastrada com período sobreposto para esta empresa. Encerre o período anterior antes de iniciar um novo.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'id_regime.required' => 'Selecione o regime tributário.',
            'id_regime.exists' => 'O regime tributário selecionado é inválido.',
            'id_enquadramento.exists' => 'O enquadramento selecionado é inválido.',
            'data_inicio.required' => 'Informe a data de início de vigência.',
            'data_inicio.date' => 'Informe uma data de início válida.',
            'data_fim.date' => 'Informe uma data de fim válida.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\RegimeTributario;
use App\Rules\CnpjValido;
use App\Support\CnpjHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cnpj' => CnpjHelper::format($this->input('cnpj')),
            'razao_social' => trim((string) $this->input('razao_social')),
            'ie' => ($ie = trim((string) $this->input('ie'))) !== '' ? $ie : null,
            'data_fim' => ($df = trim((string) $this->input('data_fim'))) !== '' ? $df : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'razao_social' => ['required', 'string', 'max:180'],
            'cnpj' => ['required', 'string', 'max:18', new CnpjValido, 'unique:empresa,cnpj'],
            'ie' => ['nullable', 'string', 'max:30'],
            'id_uf' => ['required', 'integer', 'exists:uf,id_uf'],
            'id_regime' => ['required', 'integer', 'exists:regime_tributario,id_regime'],
            'id_enquadramento' => ['nullable', 'integer', 'exists:enquadramento,id_enquadramento'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('id_regime')) {
                return;
            }

            $regime = RegimeTributario::find($this->input('id_regime'));
            if ($regime && $regime->isSimplesNacional() && empty($this->input('id_enquadramento'))) {
                $validator->errors()->add(
                    'id_enquadramento',
                    'Para empresas no Simples Nacional, selecione o enquadramento (MEI, ME ou EPP).'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'razao_social.required' => 'Informe a razão social da empresa.',
            'razao_social.max' => 'A razão social deve ter no máximo 180 caracteres.',
            'cnpj.required' => 'Informe o CNPJ da empresa.',
            'cnpj.unique' => 'Já existe uma empresa cadastrada com este CNPJ.',
            'ie.max' => 'A inscrição estadual deve ter no máximo 30 caracteres.',
            'id_uf.required' => 'Selecione a UF da empresa.',
            'id_uf.exists' => 'A UF selecionada é inválida.',
            'id_regime.required' => 'Selecione o regime tributário inicial.',
            'id_regime.exists' => 'O regime tributário selecionado é inválido.',
            'id_enquadramento.exists' => 'O enquadramento selecionado é inválido.',
            'data_inicio.required' => 'Informe a data de início de vigência do regime.',
            'data_inicio.date' => 'Informe uma data de início válida.',
            'data_fim.date' => 'Informe uma data de fim válida.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }
}

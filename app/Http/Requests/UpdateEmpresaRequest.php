<?php

namespace App\Http\Requests;

use App\Models\Empresa;
use App\Rules\CnpjValido;
use App\Support\CnpjHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmpresaRequest extends FormRequest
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
        ]);
    }

    public function rules(): array
    {
        $empresa = $this->route('empresa');
        $empresaId = $empresa instanceof Empresa ? $empresa->id_empresa : $empresa;

        return [
            'razao_social' => ['required', 'string', 'max:180'],
            'cnpj' => [
                'required',
                'string',
                'max:18',
                new CnpjValido,
                Rule::unique('empresa', 'cnpj')->ignore($empresaId, 'id_empresa'),
            ],
            'ie' => ['nullable', 'string', 'max:30'],
            'id_uf' => ['required', 'integer', 'exists:uf,id_uf'],
        ];
    }

    public function messages(): array
    {
        return [
            'razao_social.required' => 'Informe a razão social da empresa.',
            'razao_social.max' => 'A razão social deve ter no máximo 180 caracteres.',
            'cnpj.required' => 'Informe o CNPJ da empresa.',
            'cnpj.unique' => 'Já existe outra empresa cadastrada com este CNPJ.',
            'ie.max' => 'A inscrição estadual deve ter no máximo 30 caracteres.',
            'id_uf.required' => 'Selecione a UF da empresa.',
            'id_uf.exists' => 'A UF selecionada é inválida.',
        ];
    }
}

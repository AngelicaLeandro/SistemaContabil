<?php

namespace App\Rules;

use App\Support\CnpjHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CnpjValido implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! CnpjHelper::isValid(is_string($value) ? $value : null)) {
            $fail('Informe um CNPJ válido (14 dígitos com dígitos verificadores corretos).');
        }
    }
}

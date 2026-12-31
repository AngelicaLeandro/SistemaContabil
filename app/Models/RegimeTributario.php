<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegimeTributario extends Model
{
    public const SIMPLES_NACIONAL = 'Simples Nacional';

    protected $table = 'regime_tributario';

    protected $primaryKey = 'id_regime';

    public $timestamps = false;

    protected $fillable = [
        'descricao',
    ];

    public function tributacoesEmpresa(): HasMany
    {
        return $this->hasMany(TributacaoEmpresa::class, 'id_regime', 'id_regime');
    }

    public function isSimplesNacional(): bool
    {
        return mb_strtolower($this->descricao) === mb_strtolower(self::SIMPLES_NACIONAL);
    }
}

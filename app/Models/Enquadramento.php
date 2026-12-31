<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquadramento extends Model
{
    protected $table = 'enquadramento';

    protected $primaryKey = 'id_enquadramento';

    public $timestamps = false;

    protected $fillable = [
        'descricao',
    ];

    public function tributacoesEmpresa(): HasMany
    {
        return $this->hasMany(TributacaoEmpresa::class, 'id_enquadramento', 'id_enquadramento');
    }
}

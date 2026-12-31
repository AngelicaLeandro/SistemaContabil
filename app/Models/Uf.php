<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Uf extends Model
{
    protected $table = 'uf';

    protected $primaryKey = 'id_uf';

    public $timestamps = false;

    protected $fillable = [
        'sigla',
        'nome',
    ];

    public function empresas(): HasMany
    {
        return $this->hasMany(Empresa::class, 'id_uf', 'id_uf');
    }
}

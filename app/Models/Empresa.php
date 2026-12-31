<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Empresa extends Model
{
    protected $table = 'empresa';

    protected $primaryKey = 'id_empresa';

    protected $fillable = [
        'cnpj',
        'razao_social',
        'ie',
        'id_uf',
        'ultimo_acesso',
    ];

    protected $casts = [
        'ultimo_acesso' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_empresa';
    }

    public function uf(): BelongsTo
    {
        return $this->belongsTo(Uf::class, 'id_uf', 'id_uf');
    }

    public function tributacoes(): HasMany
    {
        return $this->hasMany(TributacaoEmpresa::class, 'id_empresa', 'id_empresa')
            ->orderByDesc('data_inicio')
            ->orderByDesc('id_tributacao_empresa');
    }

    public function tributacaoAtual(): HasOne
    {
        $hoje = now()->toDateString();

        return $this->hasOne(TributacaoEmpresa::class, 'id_empresa', 'id_empresa')
            ->whereDate('data_inicio', '<=', $hoje)
            ->where(function ($query) use ($hoje) {
                $query->whereNull('data_fim')
                    ->orWhereDate('data_fim', '>=', $hoje);
            })
            ->orderByDesc('data_inicio');
    }

    public function tributacaoNaData(CarbonInterface|string $data): ?TributacaoEmpresa
    {
        $date = $data instanceof CarbonInterface ? $data->toDateString() : Carbon::parse($data)->toDateString();

        return $this->tributacoes()
            ->with(['regime', 'enquadramento'])
            ->whereDate('data_inicio', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('data_fim')
                    ->orWhereDate('data_fim', '>=', $date);
            })
            ->first();
    }

    public function getRegimeAtualLabelAttribute(): string
    {
        $atual = $this->relationLoaded('tributacaoAtual')
            ? $this->tributacaoAtual
            : $this->tributacaoAtual()->with(['regime', 'enquadramento'])->first();

        if (! $atual) {
            $atual = $this->relationLoaded('tributacoes')
                ? $this->tributacoes->first()
                : $this->tributacoes()->with(['regime', 'enquadramento'])->first();
        }

        if (! $atual || ! $atual->regime) {
            return 'Não definido';
        }

        if ($atual->enquadramento) {
            return $atual->regime->descricao.' — '.$atual->enquadramento->descricao;
        }

        return $atual->regime->descricao;
    }

    public function registrarAcesso(): void
    {
        $this->forceFill(['ultimo_acesso' => now()])->save();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TributacaoEmpresa extends Model
{
    protected $table = 'tributacao_empresa';

    protected $primaryKey = 'id_tributacao_empresa';

    protected $fillable = [
        'id_empresa',
        'id_regime',
        'id_enquadramento',
        'data_inicio',
        'data_fim',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_tributacao_empresa';
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }

    public function regime(): BelongsTo
    {
        return $this->belongsTo(RegimeTributario::class, 'id_regime', 'id_regime');
    }

    public function enquadramento(): BelongsTo
    {
        return $this->belongsTo(Enquadramento::class, 'id_enquadramento', 'id_enquadramento');
    }

    public function scopeVigenteEm(Builder $query, string $data): Builder
    {
        $date = Carbon::parse($data)->toDateString();

        return $query->whereDate('data_inicio', '<=', $date)
            ->where(function (Builder $q) use ($date) {
                $q->whereNull('data_fim')
                    ->orWhereDate('data_fim', '>=', $date);
            });
    }

    public function isVigente(): bool
    {
        $hoje = now()->startOfDay();

        if ($this->data_inicio && $this->data_inicio->gt($hoje)) {
            return false;
        }

        return $this->data_fim === null || $this->data_fim->gte($hoje);
    }

    public function getVigenciaLabelAttribute(): string
    {
        $inicio = $this->data_inicio ? $this->data_inicio->format('d/m/Y') : '—';
        $fim = $this->data_fim ? $this->data_fim->format('d/m/Y') : 'Atual';

        return "{$inicio} até {$fim}";
    }

    /**
     * Regra de integridade (modelo_completo_sistema.pdf, seção 5):
     * Impede tributações simultâneas (sobreposição de intervalos) para a mesma empresa.
     *
     * Dois intervalos [A_ini, A_fim] e [B_ini, B_fim] (com NULL = infinito) se sobrepõem quando:
     * (B_fim IS NULL OR A_ini <= B_fim) AND (A_fim IS NULL OR B_ini <= A_fim).
     */
    public static function hasOverlap(
        int $idEmpresa,
        string $dataInicio,
        ?string $dataFim = null,
        ?int $ignoreId = null
    ): bool {
        $inicio = Carbon::parse($dataInicio)->toDateString();
        $fim = $dataFim ? Carbon::parse($dataFim)->toDateString() : null;

        return self::query()
            ->where('id_empresa', $idEmpresa)
            ->when($ignoreId !== null, fn (Builder $q) => $q->where('id_tributacao_empresa', '!=', $ignoreId))
            ->where(function (Builder $q) use ($inicio) {
                $q->whereNull('data_fim')
                    ->orWhereDate('data_fim', '>=', $inicio);
            })
            ->when($fim !== null, function (Builder $q) use ($fim) {
                $q->whereDate('data_inicio', '<=', $fim);
            })
            ->exists();
    }
}

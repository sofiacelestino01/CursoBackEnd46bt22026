<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agendamento extends Model
{
    protected $fillable = [
        'aluno_id',
        'profissional',
        'sala',
        'data_agendamento',
        'hora_inicio',
        'hora_fim',
        'valor_total',
        'status',
        'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'data_agendamento' => 'date',
            'valor_total' => 'decimal:2',
        ];
    }

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(
            Produto::class,
            'itens_agendamento'
        )->withPivot([
            'quantidade',
            'preco_unitario',
        ])->withTimestamps();
    }
}
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produto extends Model
{
    protected $fillable = [
        'categoria_id',
        'nome',
        'descricao',
        'tipo',
        'preco',
        'status',
        'duracao_minutos',
        'quantidade_estoque',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function agendamentos(): BelongsToMany
    {
        return $this->belongsToMany(
            Agendamento::class,
            'itens_agendamento'
        )->withPivot([
            'quantidade',
            'preco_unitario',
        ])->withTimestamps();
    }
}
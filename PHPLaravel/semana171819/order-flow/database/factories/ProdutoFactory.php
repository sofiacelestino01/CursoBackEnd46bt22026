<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoFactory extends Factory
{
    public function definition(): array
    {
        $tipo = fake()->randomElement(['PRODUTO', 'SERVICO']);

        return [
            'categoria_id' => Categoria::factory(),
            'nome' => fake()->words(2, true),
            'descricao' => fake()->sentence(),
            'tipo' => $tipo,
            'preco' => fake()->randomFloat(2, 20, 300),
            'status' => 'ATIVO',
            'duracao_minutos' => $tipo === 'SERVICO' ? 50 : null,
            'quantidade_estoque' => $tipo === 'PRODUTO' ? fake()->numberBetween(1, 50) : null,
        ];
    }
}
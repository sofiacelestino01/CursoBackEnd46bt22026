<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlunoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'cpf' => fake()->unique()->numerify('###########'),
            'objetivo_fisico' => fake()->randomElement([
                'Condicionamento físico',
                'Melhora da postura',
                'Flexibilidade',
                'Fortalecimento muscular',
            ]),
            'telefone' => fake()->numerify('(##) 9####-####'),
            'restricoes_medicas' => null,
        ];
    }
}
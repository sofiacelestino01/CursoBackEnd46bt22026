<?php

namespace Database\Factories;

use App\Models\Aluno;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgendamentoFactory extends Factory
{
    public function definition(): array
    {
        $inicio = fake()->numberBetween(8, 16);

        return [
            'aluno_id' => Aluno::factory(),
            'profissional' => fake()->randomElement([
                'Mariana Silva',
                'Camila Oliveira',
                'Juliana Santos',
            ]),
            'sala' => fake()->randomElement([
                'Sala 01',
                'Sala 02',
                'Sala 03',
            ]),
            'data_agendamento' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'hora_inicio' => sprintf('%02d:00:00', $inicio),
            'hora_fim' => sprintf('%02d:00:00', $inicio + 1),
            'valor_total' => 0,
            'status' => 'PENDENTE',
            'observacoes' => null,
        ];
    }
}
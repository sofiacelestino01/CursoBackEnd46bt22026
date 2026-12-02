<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Agendamento;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaPilates = Categoria::create([
            'nome' => 'Pilates',
            'descricao' => 'Aulas e atividades de Pilates.',
        ]);

        $categoriaAvaliacao = Categoria::create([
            'nome' => 'Avaliações',
            'descricao' => 'Avaliações físicas e acompanhamento.',
        ]);

        $categoriaAcessorios = Categoria::create([
            'nome' => 'Acessórios',
            'descricao' => 'Produtos utilizados nos treinos.',
        ]);

        $servicoPilates = Produto::create([
            'categoria_id' => $categoriaPilates->id,
            'nome' => 'Aula de Pilates',
            'descricao' => 'Aula individual de Pilates.',
            'tipo' => 'SERVICO',
            'preco' => 100.00,
            'status' => 'ATIVO',
            'duracao_minutos' => 50,
            'quantidade_estoque' => null,
        ]);

        Produto::create([
            'categoria_id' => $categoriaAvaliacao->id,
            'nome' => 'Avaliação Física',
            'descricao' => 'Avaliação física inicial.',
            'tipo' => 'SERVICO',
            'preco' => 80.00,
            'status' => 'ATIVO',
            'duracao_minutos' => 60,
            'quantidade_estoque' => null,
        ]);

        Produto::create([
            'categoria_id' => $categoriaAcessorios->id,
            'nome' => 'Faixa Elástica',
            'descricao' => 'Acessório para exercícios.',
            'tipo' => 'PRODUTO',
            'preco' => 35.00,
            'status' => 'ATIVO',
            'duracao_minutos' => null,
            'quantidade_estoque' => 20,
        ]);

        $alunos = Aluno::factory(10)->create();

        foreach ($alunos->take(5)->values() as $indice => $aluno) {
            $horaInicio = 8 + $indice;
            $horaFim = $horaInicio + 1;

            $agendamento = Agendamento::create([
                'aluno_id' => $aluno->id,
                'profissional' => 'Mariana Souza',
                'sala' => 'Sala 01',
                'data_agendamento' => now()->addDays(5)->toDateString(),
                'hora_inicio' => sprintf('%02d:00:00', $horaInicio),
                'hora_fim' => sprintf('%02d:00:00', $horaFim),
                'valor_total' => $servicoPilates->preco,
                'status' => 'PENDENTE',
                'observacoes' => 'Agendamento de demonstração.',
            ]);

            $agendamento->produtos()->attach($servicoPilates->id, [
                'quantidade' => 1,
                'preco_unitario' => $servicoPilates->preco,
            ]);
        }
    }
}

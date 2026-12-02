@extends('layouts.app')

@section('titulo', 'Visualizar agendamento')

@section('conteudo')

<div class="container">
    <h1>Detalhes do agendamento</h1>

    <p><strong>Aluno:</strong> {{ $agendamento->aluno->nome }}</p>

    <p><strong>Profissional:</strong> {{ $agendamento->profissional }}</p>

    <p><strong>Sala:</strong> {{ $agendamento->sala }}</p>

    <p><strong>Data:</strong>
        {{ $agendamento->data_agendamento->format('d/m/Y') }}
    </p>

    <p><strong>Horário:</strong>
        {{ substr($agendamento->hora_inicio, 0, 5) }}
        até
        {{ substr($agendamento->hora_fim, 0, 5) }}
    </p>

    <p><strong>Status:</strong> {{ $agendamento->status }}</p>

    <h3>Itens selecionados</h3>

    @foreach ($agendamento->produtos as $produto)
        <p>
            {{ $produto->nome }}
            - R$ {{ number_format((float) $produto->pivot->preco_unitario, 2, ',', '.') }}
        </p>
    @endforeach

    <p>
        <strong>Valor total:</strong>
        R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}
    </p>

    <p><strong>Observações:</strong>
        {{ $agendamento->observacoes ?? 'Nenhuma' }}
    </p>

    <a href="{{ route('agendamentos.edit', $agendamento) }}">Editar</a>
    |
    <a href="{{ route('agendamentos.index') }}">Voltar</a>
</div>

@endsection
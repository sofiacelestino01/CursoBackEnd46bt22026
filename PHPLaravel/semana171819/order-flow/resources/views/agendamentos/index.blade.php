@extends('layouts.app')

@section('titulo', 'Agendamentos')

@section('conteudo')

<div class="container">
    <h1>Agendamentos</h1>

    @include('components.alerta')

    <a href="{{ route('agendamentos.create') }}">Novo agendamento</a>

    <br><br>

    @if ($agendamentos->count() > 0)

        <table border="1" cellpadding="10" width="100%">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Profissional</th>
                    <th>Sala</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($agendamentos as $agendamento)
                    <tr>
                        <td>{{ $agendamento->aluno->nome }}</td>
                        <td>{{ $agendamento->data_agendamento->format('d/m/Y') }}</td>
                        <td>
                            {{ substr($agendamento->hora_inicio, 0, 5) }}
                            até
                            {{ substr($agendamento->hora_fim, 0, 5) }}
                        </td>
                        <td>{{ $agendamento->profissional }}</td>
                        <td>{{ $agendamento->sala }}</td>
                        <td>R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</td>
                        <td>{{ $agendamento->status }}</td>
                        <td>
                            <a href="{{ route('agendamentos.show', $agendamento) }}">Ver</a>
                            |
                            <a href="{{ route('agendamentos.edit', $agendamento) }}">Editar</a>

                            @if ($agendamento->status !== 'CANCELADO')
                                |
                                <form action="{{ route('agendamentos.destroy', $agendamento) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <br>
        {{ $agendamentos->links() }}

    @else
        <p>Nenhum agendamento cadastrado.</p>
    @endif
</div>

@endsection
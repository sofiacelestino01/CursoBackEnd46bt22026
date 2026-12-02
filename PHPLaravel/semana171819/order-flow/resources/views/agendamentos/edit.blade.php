@extends('layouts.app')

@section('titulo', 'Editar agendamento')

@section('conteudo')

<div class="container">
    <h1>Editar agendamento</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('agendamentos.update', $agendamento) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="aluno_id">Aluno:</label>
        <select name="aluno_id" id="aluno_id" required>
            @foreach ($alunos as $aluno)
                <option value="{{ $aluno->id }}"
                    @selected(old('aluno_id', $agendamento->aluno_id) == $aluno->id)>
                    {{ $aluno->nome }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="profissional">Profissional:</label>
        <input type="text" name="profissional" id="profissional"
               value="{{ old('profissional', $agendamento->profissional) }}" required>

        <br><br>

        <label for="sala">Sala:</label>
        <input type="text" name="sala" id="sala"
               value="{{ old('sala', $agendamento->sala) }}" required>

        <br><br>

        <label for="data_agendamento">Data:</label>
        <input type="date" name="data_agendamento" id="data_agendamento"
               value="{{ old('data_agendamento', $agendamento->data_agendamento->format('Y-m-d')) }}"
               min="{{ date('Y-m-d') }}" required>

        <br><br>

        <label for="hora_inicio">Horário de início:</label>
        <input type="time" name="hora_inicio" id="hora_inicio"
               value="{{ old('hora_inicio', substr($agendamento->hora_inicio, 0, 5)) }}"
               required>

        <br><br>

        <label for="hora_fim">Horário de término:</label>
        <input type="time" name="hora_fim" id="hora_fim"
               value="{{ old('hora_fim', substr($agendamento->hora_fim, 0, 5)) }}"
               required>

        <br><br>

        <label>Produtos e serviços:</label>

        @foreach ($produtos as $produto)
            <div>
                <label>
                    <input type="checkbox" name="produtos[]"
                           value="{{ $produto->id }}"
                           @checked(
                               in_array(
                                   $produto->id,
                                   old('produtos', $agendamento->produtos->pluck('id')->toArray())
                               )
                           )>

                    {{ $produto->nome }}
                    - R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}
                </label>
            </div>
        @endforeach

        <br>

        <label for="observacoes">Observações:</label>
        <textarea name="observacoes" id="observacoes">{{ old('observacoes', $agendamento->observacoes) }}</textarea>

        <br><br>

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('agendamentos.index') }}">Cancelar</a>
    </form>
</div>

@endsection
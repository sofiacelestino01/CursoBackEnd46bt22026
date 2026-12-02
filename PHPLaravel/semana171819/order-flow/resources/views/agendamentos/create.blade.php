@extends('layouts.app')

@section('titulo', 'Novo agendamento')

@section('conteudo')

<div class="container">
    <h1>Novo agendamento</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('agendamentos.store') }}" method="POST">
        @csrf

        <label for="aluno_id">Aluno:</label>
        <select name="aluno_id" id="aluno_id" required>
            <option value="">Selecione um aluno</option>
            @foreach ($alunos as $aluno)
                <option value="{{ $aluno->id }}"
                    @selected(old('aluno_id') == $aluno->id)>
                    {{ $aluno->nome }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="profissional">Profissional:</label>
        <input type="text" name="profissional" id="profissional"
               value="{{ old('profissional') }}" required>

        <br><br>

        <label for="sala">Sala:</label>
        <input type="text" name="sala" id="sala"
               value="{{ old('sala') }}" required>

        <br><br>

        <label for="data_agendamento">Data:</label>
        <input type="date" name="data_agendamento" id="data_agendamento"
               value="{{ old('data_agendamento') }}"
               min="{{ date('Y-m-d') }}" required>

        <br><br>

        <label for="hora_inicio">Horário de início:</label>
        <input type="time" name="hora_inicio" id="hora_inicio"
               value="{{ old('hora_inicio') }}" required>

        <br><br>

        <label for="hora_fim">Horário de término:</label>
        <input type="time" name="hora_fim" id="hora_fim"
               value="{{ old('hora_fim') }}" required>

        <br><br>

        <label>Produtos e serviços:</label>

        @foreach ($produtos as $produto)
            <div>
                <label>
                    <input type="checkbox" name="produtos[]"
                           value="{{ $produto->id }}"
                           @checked(in_array($produto->id, old('produtos', [])))>

                    {{ $produto->nome }}
                    - R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}
                    ({{ $produto->tipo }})
                </label>
            </div>
        @endforeach

        <br>

        <label for="observacoes">Observações:</label>
        <textarea name="observacoes" id="observacoes">{{ old('observacoes') }}</textarea>

        <br><br>

        <button type="submit">Salvar agendamento</button>
        <a href="{{ route('agendamentos.index') }}">Cancelar</a>
    </form>
</div>

@endsection
@extends('layouts.app')

@section('titulo', 'Visualizar aluno')

@section('conteudo')

<div class="container">

    <h1>Dados do aluno</h1>

    <p><strong>Nome:</strong> {{ $aluno->nome }}</p>

    <p><strong>CPF:</strong> {{ $aluno->cpf }}</p>

    <p><strong>Objetivo físico:</strong> {{ $aluno->objetivo_fisico }}</p>

    <p><strong>Telefone:</strong> {{ $aluno->telefone }}</p>

    <p><strong>Restrições médicas:</strong>
        {{ $aluno->restricoes_medicas ?? 'Nenhuma informada' }}
    </p>

    <br>

    <a href="{{ route('alunos.edit', $aluno) }}">Editar aluno</a>

    |

    <a href="{{ route('alunos.index') }}">Voltar para a lista</a>

</div>

@endsection
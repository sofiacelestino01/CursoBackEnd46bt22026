@extends('layouts.app')

@section('titulo', 'Editar aluno')

@section('conteudo')

<div class="container">

    <h1>Editar aluno</h1>

    <p>Atualize as informações do aluno.</p>

    @include('components.alerta')

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('alunos.update', $aluno) }}" method="POST">

        @csrf
        @method('PUT')

        <label for="nome">Nome:</label>
        <input
            type="text"
            name="nome"
            id="nome"
            value="{{ old('nome', $aluno->nome) }}"
            required
        >

        <br><br>

        <label for="cpf">CPF:</label>
        <input
            type="text"
            name="cpf"
            id="cpf"
            value="{{ old('cpf', $aluno->cpf) }}"
            required
        >

        <br><br>

        <label for="objetivo_fisico">Objetivo físico:</label>
        <input
            type="text"
            name="objetivo_fisico"
            id="objetivo_fisico"
            value="{{ old('objetivo_fisico', $aluno->objetivo_fisico) }}"
            required
        >

        <br><br>

        <label for="telefone">Telefone:</label>
        <input
            type="text"
            name="telefone"
            id="telefone"
            value="{{ old('telefone', $aluno->telefone) }}"
            required
        >

        <br><br>

        <label for="restricoes_medicas">Restrições médicas:</label>
        <textarea
            name="restricoes_medicas"
            id="restricoes_medicas"
        >{{ old('restricoes_medicas', $aluno->restricoes_medicas) }}</textarea>

        <br><br>

        <button type="submit">Salvar alterações</button>

        <a href="{{ route('alunos.index') }}">Cancelar</a>

    </form>

</div>

@endsection
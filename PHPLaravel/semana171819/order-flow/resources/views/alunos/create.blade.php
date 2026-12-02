@extends('layouts.app')

@section('titulo', 'Cadastrar aluno')

@section('conteudo')

<div class="container">

    <h1>Cadastrar aluno</h1>

    <p>Preencha os dados do aluno.</p>

    @include('components.alerta')

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('alunos.store') }}" method="POST">

        @csrf

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome"
               value="{{ old('nome') }}" required>

        <br><br>

        <label for="cpf">CPF:</label>
        <input type="text" name="cpf" id="cpf"
               value="{{ old('cpf') }}" required>

        <br><br>

        <label for="objetivo_fisico">Objetivo físico:</label>
        <input type="text" name="objetivo_fisico" id="objetivo_fisico"
               value="{{ old('objetivo_fisico') }}" required>

        <br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" id="telefone"
               value="{{ old('telefone') }}" required>

        <br><br>

        <label for="restricoes_medicas">Restrições médicas:</label>
        <textarea name="restricoes_medicas"
                  id="restricoes_medicas">{{ old('restricoes_medicas') }}</textarea>

        <br><br>

        <button type="submit">Salvar aluno</button>

        <a href="{{ route('alunos.index') }}">Cancelar</a>

    </form>

</div>

@endsection
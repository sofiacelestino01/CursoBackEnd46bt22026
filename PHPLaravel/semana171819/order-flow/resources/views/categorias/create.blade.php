@extends('layouts.app')

@section('titulo', 'Nova categoria')

@section('conteudo')

<div class="container">
    <h1>Cadastrar categoria</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome"
               value="{{ old('nome') }}" required>

        <br><br>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao">{{ old('descricao') }}</textarea>

        <br><br>

        <button type="submit">Salvar categoria</button>
        <a href="{{ route('categorias.index') }}">Cancelar</a>
    </form>
</div>

@endsection
@extends('layouts.app')

@section('titulo', 'Editar categoria')

@section('conteudo')

<div class="container">
    <h1>Editar categoria</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome"
               value="{{ old('nome', $categoria->nome) }}" required>

        <br><br>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao">{{ old('descricao', $categoria->descricao) }}</textarea>

        <br><br>

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('categorias.index') }}">Cancelar</a>
    </form>
</div>

@endsection
@extends('layouts.app')

@section('titulo', 'Visualizar categoria')

@section('conteudo')

<div class="container">
    <h1>Dados da categoria</h1>

    <p><strong>Nome:</strong> {{ $categoria->nome }}</p>
    <p><strong>Descrição:</strong> {{ $categoria->descricao ?? 'Não informada' }}</p>

    <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>
    |
    <a href="{{ route('categorias.index') }}">Voltar</a>
</div>

@endsection
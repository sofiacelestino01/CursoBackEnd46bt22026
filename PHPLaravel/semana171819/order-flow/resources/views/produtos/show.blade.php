@extends('layouts.app')

@section('titulo', 'Visualizar produto')

@section('conteudo')

<div class="container">
    <h1>Detalhes do produto ou serviço</h1>

    <p><strong>Nome:</strong> {{ $produto->nome }}</p>
    <p><strong>Categoria:</strong> {{ $produto->categoria->nome }}</p>
    <p><strong>Descrição:</strong> {{ $produto->descricao ?? 'Não informada' }}</p>
    <p><strong>Tipo:</strong> {{ $produto->tipo }}</p>
    <p><strong>Preço:</strong> R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</p>
    <p><strong>Status:</strong> {{ $produto->status }}</p>
    <p><strong>Duração:</strong> {{ $produto->duracao_minutos ?? 'Não se aplica' }} {{ $produto->duracao_minutos ? 'minutos' : '' }}</p>
    <p><strong>Estoque:</strong> {{ $produto->quantidade_estoque ?? 'Não se aplica' }}</p>

    <a href="{{ route('produtos.edit', $produto) }}">Editar</a>
    |
    <a href="{{ route('produtos.index') }}">Voltar</a>
</div>

@endsection
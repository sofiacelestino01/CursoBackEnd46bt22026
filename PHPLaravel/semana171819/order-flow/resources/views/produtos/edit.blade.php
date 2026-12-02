@extends('layouts.app')

@section('titulo', 'Editar produto')

@section('conteudo')

<div class="container">
    <h1>Editar produto ou serviço</h1>

    @include('components.alerta')

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="categoria_id">Categoria:</label>
        <select name="categoria_id" id="categoria_id" required>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome"
               value="{{ old('nome', $produto->nome) }}" required>

        <br><br>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao">{{ old('descricao', $produto->descricao) }}</textarea>

        <br><br>

        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo" required>
            <option value="PRODUTO" @selected(old('tipo', $produto->tipo) === 'PRODUTO')>Produto</option>
            <option value="SERVICO" @selected(old('tipo', $produto->tipo) === 'SERVICO')>Serviço</option>
        </select>

        <br><br>

        <label for="preco">Preço:</label>
        <input type="number" name="preco" id="preco"
               step="0.01" min="0.01"
               value="{{ old('preco', $produto->preco) }}" required>

        <br><br>

        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <option value="ATIVO" @selected(old('status', $produto->status) === 'ATIVO')>Ativo</option>
            <option value="INATIVO" @selected(old('status', $produto->status) === 'INATIVO')>Inativo</option>
        </select>

        <br><br>

        <label for="duracao_minutos">Duração em minutos (para serviços):</label>
        <input type="number" name="duracao_minutos" id="duracao_minutos"
               min="1"
               value="{{ old('duracao_minutos', $produto->duracao_minutos) }}">

        <br><br>

        <label for="quantidade_estoque">Quantidade em estoque (para produtos):</label>
        <input type="number" name="quantidade_estoque" id="quantidade_estoque"
               min="0"
               value="{{ old('quantidade_estoque', $produto->quantidade_estoque) }}">

        <br><br>

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('produtos.index') }}">Cancelar</a>
    </form>
</div>

@endsection
@extends('layouts.app')

@section('titulo', 'Produtos e serviços')

@section('conteudo')

<div class="container">
    <h1>Produtos e serviços</h1>

    @include('components.alerta')

    <a href="{{ route('produtos.create') }}">Cadastrar novo item</a>

    <form action="{{ route('produtos.index') }}" method="GET">
        <br>
        <input type="text" name="busca"
               placeholder="Pesquisar pelo nome"
               value="{{ request('busca') }}">

        <select name="tipo">
            <option value="">Todos os tipos</option>
            <option value="PRODUTO" @selected(request('tipo') === 'PRODUTO')>Produto</option>
            <option value="SERVICO" @selected(request('tipo') === 'SERVICO')>Serviço</option>
        </select>

        <select name="status">
            <option value="">Todos os status</option>
            <option value="ATIVO" @selected(request('status') === 'ATIVO')>Ativo</option>
            <option value="INATIVO" @selected(request('status') === 'INATIVO')>Inativo</option>
        </select>

        <button type="submit">Filtrar</button>
        <a href="{{ route('produtos.index') }}">Limpar</a>
    </form>

    <br>

    @if ($produtos->count() > 0)
        <table border="1" cellpadding="10" width="100%">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Tipo</th>
                    <th>Preço</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($produtos as $produto)
                    <tr>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ $produto->categoria->nome }}</td>
                        <td>{{ $produto->tipo }}</td>
                        <td>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
                        <td>{{ $produto->status }}</td>
                        <td>
                            <a href="{{ route('produtos.show', $produto) }}">Ver</a>
                            |
                            <a href="{{ route('produtos.edit', $produto) }}">Editar</a>
                            |
                            <form action="{{ route('produtos.destroy', $produto) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <br>
        {{ $produtos->links() }}
    @else
        <p>Nenhum produto ou serviço encontrado.</p>
    @endif
</div>

@endsection
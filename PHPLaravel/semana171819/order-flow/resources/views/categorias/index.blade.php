@extends('layouts.app')

@section('titulo', 'Categorias')

@section('conteudo')

<div class="container">
    <h1>Categorias</h1>

    @include('components.alerta')

    <a href="{{ route('categorias.create') }}">Nova categoria</a>

    <br><br>

    @if ($categorias->count() > 0)
        <table border="1" cellpadding="10" width="100%">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->nome }}</td>
                        <td>{{ $categoria->descricao }}</td>
                        <td>
                            <a href="{{ route('categorias.show', $categoria) }}">Ver</a>
                            |
                            <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>
                            |
                            <form action="{{ route('categorias.destroy', $categoria) }}"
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

        {{ $categorias->links() }}
    @else
        <p>Nenhuma categoria cadastrada.</p>
    @endif
</div>

@endsection
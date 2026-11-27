@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card">

    <h2>{{ $titulo }}</h2>

    <a href="{{ route('ordens.create') }}" class="btn btn-success">
        + Nova Ordem
    </a>

    @include('partials._barra_filtro', ['filtroAtual' => $filtroAtivo])

    <table>

        <thead>
            <tr>
                <th>Código</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Prazo</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($ordens as $o)

                <tr style="background:{{ $loop->even ? '#1e293b' : '#0f172a' }}">

                    <td>{{ $o->codigo }}</td>
                    <td>{{ $o->titulo }}</td>
                    <td>{{ $o->tipo }}</td>

                    <td>
                        <x-badge-prioridade :nivel="$o->prioridade" />
                    </td>

                    <td>
                        <x-badge-status :status="$o->status" />
                    </td>

                    <td>{{ date('d/m/Y', strtotime($o->prazo_limite)) }}</td>

                    <td>

                        <a href="{{ route('ordens.show', $o) }}" class="btn">
                            Ver
                        </a>

                        <a href="{{ route('ordens.edit', $o) }}" class="btn">
                            Editar
                        </a>

                        <form action="{{ route('ordens.destroy', $o) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn" style="background:#dc2626">
                                Excluir
                            </button>
                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">Nenhuma ordem encontrada.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
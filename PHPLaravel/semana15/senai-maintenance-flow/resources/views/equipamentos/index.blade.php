@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card">

    <h2>{{ $titulo }}</h2>

    <a href="{{ route('equipamentos.create') }}" class="btn btn-success">
        + Novo Equipamento
    </a>

    <table>

        <thead>
            <tr>
                <th>Item</th>
                <th>TAG</th>
                <th>Equipamento</th>
                <th>Setor</th>
                <th>Criticidade</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($equipamentos as $maq)

                <tr style="background:{{ $loop->even ? '#1e293b' : '#0f172a' }}">

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $maq->tag }}</td>
                    <td>{{ $maq->nome }}</td>
                    <td>{{ $maq->setor }}</td>

                    <td>
                        <x-badge-prioridade :nivel="$maq->criticidade" />
                    </td>

                    <td>
                        <x-badge-status :status="$maq->status" />
                    </td>

                    <td>

                        <a href="{{ route('equipamentos.edit', $maq) }}" class="btn">
                            Editar
                        </a>

                        <form action="{{ route('equipamentos.destroy', $maq) }}" method="POST" style="display:inline">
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
                    <td colspan="7">Nenhum equipamento cadastrado.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
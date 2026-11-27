@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('conteudo')

<div class="card">

    <h2>Monitoramento de Manutenção Fabril</h2>

    <p>Visão geral dos equipamentos e ordens de serviço.</p>

    <a href="{{ route('ordens.create') }}" class="btn btn-success">
        + Abrir Ordem de Serviço
    </a>

    <div class="grid-stats">

        <x-card-kpi
            titulo="Total de Máquinas"
            :valor="$totalEquipamentos"
            subtitulo="Cadastradas"
        />

        <x-card-kpi
            titulo="Em Operação"
            :valor="$equipamentosOperando"
            cor="#4ade80"
        />

        <x-card-kpi
            titulo="O.S. Abertas"
            :valor="$ordensAbertas"
            cor="#f59e0b"
        />

        <x-card-kpi
            titulo="Chamados Críticos"
            :valor="$ordensCriticas"
            cor="#f87171"
        />

    </div>

    <h3>Chamados Recentes</h3>

    <table>

        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Prioridade</th>
                <th>Técnico</th>
                <th>Prazo</th>
            </tr>
        </thead>

        <tbody>

            @forelse($ultimasOrdens as $ordem)

                <tr>
                    <td>{{ $ordem->codigo }}</td>
                    <td>{{ $ordem->titulo }}</td>
                    <td>
                        <x-badge-prioridade :nivel="$ordem->prioridade" />
                    </td>
                    <td>{{ $ordem->tecnico }}</td>
                    <td>{{ date('d/m/Y', strtotime($ordem->prazo_limite)) }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">Nenhuma ordem registrada.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card">

    <h2>{{ $ordem->codigo }}</h2>

    <p>
        Abertura:
        {{ date('d/m/Y', strtotime($ordem->data_abertura)) }}
    </p>

    <p>
        Prazo:
        {{ date('d/m/Y', strtotime($ordem->prazo_limite)) }}
    </p>

    <p>
        Prioridade:
        <x-badge-prioridade :nivel="$ordem->prioridade" />
    </p>

    <p>
        Status:
        <x-badge-status :status="$ordem->status" />
    </p>

    <h3>Descrição</h3>

    <p>{{ $ordem->titulo }}</p>

    <p>
        <strong>Tipo:</strong> {{ $ordem->tipo }}
    </p>

    <p>
        <strong>Técnico:</strong> {{ $ordem->tecnico }}
    </p>

    @if($equipamento)

        <h3>Equipamento</h3>

        <p><strong>TAG:</strong> {{ $equipamento->tag }}</p>
        <p><strong>Nome:</strong> {{ $equipamento->nome }}</p>
        <p><strong>Setor:</strong> {{ $equipamento->setor }}</p>
        <p><strong>Criticidade:</strong> {{ $equipamento->criticidade }}</p>

    @endif

    <br>

    <a href="{{ route('ordens.index') }}" class="btn">
        Voltar
    </a>

    <a href="{{ route('ordens.edit', $ordem) }}" class="btn">
        Editar Ordem
    </a>

    <button id="btn-imprimir" class="btn">
        Imprimir
    </button>

</div>

@endsection

@push('scripts')

<script>
    document.getElementById('btn-imprimir')
        ?.addEventListener('click', function() {
            window.print();
        });
</script>

@endpush
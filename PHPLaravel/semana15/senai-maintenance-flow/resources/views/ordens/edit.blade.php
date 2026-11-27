@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card" style="max-width:650px; margin:auto;">

    <h2>{{ $titulo }}</h2>

    <form action="{{ route('ordens.update', $ordem) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Título</label>
        <input type="text" name="titulo" value="{{ old('titulo', $ordem->titulo) }}" required>

        <br><br>

        <label>Equipamento</label>

        <select name="equipamento_id">

            @foreach($equipamentos as $e)

                <option value="{{ $e->id }}"
                    @selected(old('equipamento_id', $ordem->equipamento_id) == $e->id)>
                    {{ $e->tag }} - {{ $e->nome }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Tipo</label>

        <select name="tipo">

            @foreach(['PREVENTIVA', 'CORRETIVA', 'PREDITIVA'] as $tipo)

                <option value="{{ $tipo }}"
                    @selected(old('tipo', $ordem->tipo) === $tipo)>
                    {{ $tipo }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Prioridade</label>

        <select name="prioridade">

            @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)

                <option value="{{ $nivel }}"
                    @selected(old('prioridade', $ordem->prioridade) === $nivel)>
                    {{ $nivel }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Técnico</label>
        <input type="text" name="tecnico" value="{{ old('tecnico', $ordem->tecnico) }}" required>

        <br><br>

        <label>Prazo</label>
        <input type="date" name="prazo_limite" value="{{ old('prazo_limite', $ordem->prazo_limite) }}" required>

        <br><br>

        <label>Status</label>

        <select name="status">

            @foreach(['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'] as $status)

                <option value="{{ $status }}"
                    @selected(old('status', $ordem->status) === $status)>
                    {{ $status }}
                </option>

            @endforeach

        </select>

        <br><br>

        <button type="submit" class="btn btn-success">
            Atualizar Ordem
        </button>

    </form>

</div>

@endsection
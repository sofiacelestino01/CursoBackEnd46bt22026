@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card" style="max-width:650px; margin:auto;">

    <h2>{{ $titulo }}</h2>

    <form action="{{ route('ordens.store') }}" method="POST">

        @csrf

        <label>Título da Ocorrência</label>
        <input type="text" name="titulo" value="{{ old('titulo') }}" required>

        <br><br>

        <label>Equipamento</label>

        <select name="equipamento_id" required>

            <option value="">Selecione</option>

            @foreach($equipamentos as $e)

                <option value="{{ $e->id }}">
                    {{ $e->tag }} - {{ $e->nome }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Tipo</label>

        <select name="tipo" required>
            <option value="PREVENTIVA">Preventiva</option>
            <option value="CORRETIVA">Corretiva</option>
            <option value="PREDITIVA">Preditiva</option>
        </select>

        <br><br>

        <label>Prioridade</label>

        <select name="prioridade" required>
            <option value="BAIXA">Baixa</option>
            <option value="MEDIA">Média</option>
            <option value="ALTA">Alta</option>
            <option value="CRITICA">Crítica</option>
        </select>

        <br><br>

        <label>Técnico Responsável</label>
        <input type="text" name="tecnico" value="{{ old('tecnico') }}" required>

        <br><br>

        <label>Prazo Limite</label>
        <input type="date" name="prazo_limite" value="{{ old('prazo_limite') }}" required>

        <br><br>

        <button type="submit" class="btn btn-success">
            Registrar Chamado
        </button>

    </form>

</div>

@endsection
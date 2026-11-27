@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card" style="max-width:650px; margin:auto;">

    <h2>{{ $titulo }}</h2>

    <form action="{{ route('equipamentos.store') }}" method="POST">

        @csrf

        <label>TAG do Patrimônio</label>
        <input type="text" name="tag" value="{{ old('tag') }}" required>

        <br><br>

        <label>Nome do Equipamento</label>
        <input type="text" name="nome" value="{{ old('nome') }}" required>

        <br><br>

        <label>Setor Fabril</label>
        <input type="text" name="setor" value="{{ old('setor') }}" required>

        <br><br>

        <label>Criticidade</label>

        <select name="criticidade" required>
            @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)
                <option value="{{ $nivel }}">
                    {{ $nivel }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Status Operacional</label>

        <select name="status" required>
            @foreach(['OPERANDO', 'MANUTENCAO', 'PARADO'] as $st)
                <option value="{{ $st }}">
                    {{ $st }}
                </option>
            @endforeach
        </select>

        <br><br>

        <a href="{{ route('equipamentos.index') }}">Cancelar</a>

        <button type="submit" class="btn btn-success">
            Salvar Equipamento
        </button>

    </form>

</div>

@endsection
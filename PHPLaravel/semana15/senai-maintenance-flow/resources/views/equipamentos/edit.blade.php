@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')

<div class="card" style="max-width:650px; margin:auto;">

    <h2>{{ $titulo }}</h2>

    <form action="{{ route('equipamentos.update', $equipamento) }}" method="POST">

        @csrf
        @method('PUT')

        <label>TAG</label>
        <input type="text" name="tag" value="{{ old('tag', $equipamento->tag) }}" required>

        <br><br>

        <label>Nome</label>
        <input type="text" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>

        <br><br>

        <label>Setor</label>
        <input type="text" name="setor" value="{{ old('setor', $equipamento->setor) }}" required>

        <br><br>

        <label>Criticidade</label>

        <select name="criticidade">

            @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)

                <option value="{{ $nivel }}"
                    @selected(old('criticidade', $equipamento->criticidade) === $nivel)>
                    {{ $nivel }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Status</label>

        <select name="status">

            @foreach(['OPERANDO', 'MANUTENCAO', 'PARADO'] as $st)

                <option value="{{ $st }}"
                    @selected(old('status', $equipamento->status) === $st)>
                    {{ $st }}
                </option>

            @endforeach

        </select>

        <br><br>

        <button type="submit" class="btn btn-success">
            Atualizar Equipamento
        </button>

    </form>

</div>

@endsection
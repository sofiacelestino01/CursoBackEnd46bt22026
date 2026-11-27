<div style="margin:20px 0;">

    <strong>Filtrar por Status:</strong>

    <a href="{{ route('ordens.index') }}" class="btn">
        Todas
    </a>

    <a href="{{ route('ordens.index', ['status' => 'aberta']) }}" class="btn">
        Abertas
    </a>

    <a href="{{ route('ordens.index', ['status' => 'em_andamento']) }}" class="btn">
        Em Andamento
    </a>

    <a href="{{ route('ordens.index', ['status' => 'concluida']) }}" class="btn">
        Concluídas
    </a>

</div>
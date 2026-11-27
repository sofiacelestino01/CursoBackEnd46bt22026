@props(['status'])

@php
    $config = match(strtoupper((string)$status)) {
        'OPERANDO', 'CONCLUIDA' => ['#166534', '#bbf7d0'],
        'EM_ANDAMENTO' => ['#854d0e', '#fef08a'],
        'MANUTENCAO', 'PARADO' => ['#991b1b', '#fecaca'],
        default => ['#334155', '#cbd5e1']
    };
@endphp

<span style="background:{{ $config[0] }}; color:{{ $config[1] }}; padding:5px 8px; border-radius:4px;">
    {{ $status }}
</span>
@props(['nivel'])

@php
    $config = match(strtoupper((string)$nivel)) {
        'CRITICA' => ['#991b1b', '#fecaca', 'CRÍTICA'],
        'ALTA' => ['#854d0e', '#fef08a', 'ALTA'],
        'MEDIA' => ['#075985', '#bae6fd', 'MÉDIA'],
        default => ['#1e293b', '#94a3b8', 'BAIXA']
    };
@endphp

<span style="background:{{ $config[0] }}; color:{{ $config[1] }}; padding:5px 8px; border-radius:4px;">
    {{ $config[2] }}
</span>
@props([
    'titulo',
    'valor',
    'subtitulo' => '',
    'cor' => '#38bdf8'
])

<div style="background:#0f172a; padding:18px; border-radius:8px; text-align:center;">

    <span style="color:#94a3b8;">
        {{ $titulo }}
    </span>

    <strong style="display:block; font-size:30px; color:{{ $cor }};">
        {{ $valor }}
    </strong>

    <small style="color:#64748b;">
        {{ $subtitulo }}
    </small>

</div>
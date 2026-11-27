<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'SENAI Maintenance Flow')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            margin: 0;
            color: #f8fafc;
        }

        header {
            background: #1e293b;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: #38bdf8;
            font-size: 20px;
        }

        nav a {
            color: #94a3b8;
            text-decoration: none;
            margin-left: 15px;
        }

        nav a:hover {
            color: #38bdf8;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: #1e293b;
            border-radius: 8px;
            padding: 25px;
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }

        th {
            background: #0f172a;
            color: #94a3b8;
        }

        .btn {
            background: #0284c7;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-success {
            background: #059669;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }
    </style>

    @stack('styles')
</head>

<body>

<header>
    <h1>SENAI Maintenance Flow</h1>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('equipamentos.index') }}">Equipamentos</a>
        <a href="{{ route('ordens.index') }}">Ordens de Serviço</a>
    </nav>
</header>

<main class="container">

    @if(session('mensagem_sucesso'))
        <x-alert tipo="success">
            {{ session('mensagem_sucesso') }}
        </x-alert>
    @endif

    @yield('conteudo')

</main>

<footer>
    SENAI-SP — Desenvolvimento de Sistemas
</footer>

@stack('scripts')

</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'SENAI Tech Store')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0f172a;
            margin: 0;
            color: #f8fafc;
        }

        header {
            background: #1e293b;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #334155;
            flex-wrap: wrap;
            gap: 10px;
        }

        header h1 {
            font-size: 1.3rem;
            color: #38bdf8;
            margin: 0;
        }

        header span {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: #1e293b;
            border-radius: 10px;
            padding: 25px;
            border: 1px solid #334155;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin: 25px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 0.88rem;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }

        th {
            color: #94a3b8;
            font-weight: 600;
            background: #0f172a;
        }

        .btn {
            display: inline-block;
            background: #0284c7;
            color: white;
            padding: 9px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #0369a1;
        }

        select {
            padding: 9px 12px;
            background: #0f172a;
            border: 1px solid #475569;
            border-radius: 5px;
            color: #f8fafc;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 0.8rem;
            border-top: 1px solid #1e293b;
            margin-top: 50px;
        }

        .pagination {
            display: flex;
            gap: 8px;
            margin-top: 25px;
            justify-content: center;
            list-style: none;
            padding: 0;
            flex-wrap: wrap;
        }

        .pagination li a,
        .pagination li span {
            background: #1e293b;
            border: 1px solid #334155;
            color: #cbd5e1;
            padding: 7px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .pagination li.active span {
            background: #0284c7;
            color: white;
            border-color: #0284c7;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 10px;
            }

            .card {
                padding: 15px;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            header {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header>
        <h1>SENAI Tech Store</h1>

        <span>
            Catálogo Oficial de Hardware e Periféricos
        </span>
    </header>

    <main class="container">
        @yield('conteudo')
    </main>

    <footer>
        SENAI-SP — Habilitação Técnica em Desenvolvimento de Sistemas
        | Migrations, Seeders & Factories
    </footer>

    @stack('scripts')

</body>

</html>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo') | Studio Flow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f5f7;
            color: #333;
        }

        header {
            background: #ffffff;
            padding: 20px 40px;
            border-bottom: 1px solid #eadfe7;
        }

        header h1 {
            color: #bd5b91;
            font-size: 26px;
        }

        nav {
            background: #bd5b91;
            padding: 15px 40px;
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            min-height: 65vh;
        }

        button, .botao {
            background: #bd5b91;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button:hover, .botao:hover {
            background: #a3487b;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f2e4ed;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .alerta {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #f5e4ed;
        }
    </style>
</head>

<body>

    <header>
        <h1>Studio Flow</h1>
        <p>Gestão de Pilates e Personal Trainer</p>
    </header>

    @include('partials.navbar')

    <main>
        @include('components.alerta')

        @yield('conteudo')
    </main>

    <footer>
        Studio Flow - Sistema de Gestão
    </footer>

</body>
</html>

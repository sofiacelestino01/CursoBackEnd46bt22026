<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Order Flow')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        header {
            background-color: #1e293b;
            color: white;
            padding: 20px;
        }

        header h1 {
            font-size: 24px;
        }

        nav {
            background-color: #334155;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        nav a:hover {
            color: #38bdf8;
        }

        main {
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        button {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

    <header>
        <div class="container">
            <h1>Order Flow</h1>
            <p>Sistema de gerenciamento de pedidos</p>
        </div>
    </header>

    @include('partials.navbar')

    <main>
        <div class="container">
            @yield('conteudo')
        </div>
    </main>

    <footer>
        <p>Order Flow - Sistema de gerenciamento</p>
    </footer>

</body>

</html>

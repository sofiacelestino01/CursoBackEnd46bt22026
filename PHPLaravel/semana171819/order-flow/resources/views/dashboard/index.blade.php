@extends('layouts.app')

@section('titulo', 'Dashboard - Order Flow')

@section('conteudo')

    <h2>Dashboard</h2>

    <p>Bem-vindo ao sistema Order Flow!</p>

    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 25px;">

        <div class="card" style="flex: 1; min-width: 200px;">
            <h3>Produtos</h3>
            <p>Gerenciamento de produtos cadastrados.</p>
            <a href="/produtos">Acessar produtos</a>
        </div>

        <div class="card" style="flex: 1; min-width: 200px;">
            <h3>Clientes</h3>
            <p>Gerenciamento de clientes.</p>
            <a href="/clientes">Acessar clientes</a>
        </div>

        <div class="card" style="flex: 1; min-width: 200px;">
            <h3>Pedidos</h3>
            <p>Gerenciamento de pedidos.</p>
            <a href="/pedidos">Acessar pedidos</a>
        </div>

    </div>

@endsection
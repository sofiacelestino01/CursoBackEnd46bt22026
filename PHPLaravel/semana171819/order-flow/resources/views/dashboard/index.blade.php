
@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('conteudo')

<style>
    .boas-vindas {
        margin-bottom: 30px;
    }

    .boas-vindas h2 {
        color: #bd5b91;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .boas-vindas p {
        color: #777;
        font-size: 16px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .card-dashboard {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #eadfe7;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
    }

    .card-dashboard h3 {
        color: #bd5b91;
        margin-bottom: 12px;
    }

    .card-dashboard p {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .secao-titulo {
        margin-top: 35px;
        color: #444;
    }
</style>

<div class="boas-vindas">
    <h2>Bem-vindo ao Studio Flow!</h2>

    <p>
        Gerencie alunos, categorias, produtos, serviços e agendamentos
        em um só lugar.
    </p>
</div>

<h3 class="secao-titulo">Módulos do sistema</h3>

<div class="cards">

    <div class="card-dashboard">
        <h3>Alunos</h3>
        <p>Cadastre, consulte e gerencie os alunos do studio.</p>
        <a href="{{ route('alunos.index') }}" class="botao">
            Acessar alunos
        </a>
    </div>

    <div class="card-dashboard">
        <h3>Categorias</h3>
        <p>Organize as categorias de produtos e serviços.</p>
        <a href="{{ route('categorias.index') }}" class="botao">
            Acessar categorias
        </a>
    </div>

    <div class="card-dashboard">
        <h3>Produtos e serviços</h3>
        <p>Gerencie os serviços oferecidos e os produtos disponíveis.</p>
        <a href="{{ route('produtos.index') }}" class="botao">
            Acessar produtos
        </a>
    </div>

    <div class="card-dashboard">
        <h3>Agendamentos</h3>
        <p>Organize os horários e acompanhe os agendamentos dos alunos.</p>
        <a href="{{ route('agendamentos.index') }}" class="botao">
            Acessar agendamentos
        </a>
    </div>

</div>

@endsection

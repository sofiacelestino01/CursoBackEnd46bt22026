@extends('layouts.app')

@section('titulo', 'Produtos - Order Flow')

@section('conteudo')

    <div class="card">

        <h2>Produtos</h2>

        <p>Gerenciamento de produtos do sistema Order Flow.</p>

        <br>

        <button type="button">
            + Cadastrar Produto
        </button>

        <br><br>

        <table style="width: 100%; border-collapse: collapse;">

            <thead>
                <tr style="background-color: #e2e8f0;">
                    <th style="padding: 12px;">Código</th>
                    <th style="padding: 12px;">Nome</th>
                    <th style="padding: 12px;">Categoria</th>
                    <th style="padding: 12px;">Preço</th>
                    <th style="padding: 12px;">Estoque</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="5" style="padding: 15px; text-align: center;">
                        Nenhum produto cadastrado.
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

@endsection
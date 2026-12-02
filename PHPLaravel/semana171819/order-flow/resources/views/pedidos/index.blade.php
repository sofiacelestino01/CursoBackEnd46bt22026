@extends('layouts.app')

@section('titulo', 'Pedidos - Order Flow')

@section('conteudo')

    <div class="card">

        <h2>Pedidos</h2>

        <p>Gerenciamento dos pedidos realizados.</p>

        <br>

        <button type="button">
            + Novo Pedido
        </button>

        <br><br>

        <table style="width: 100%; border-collapse: collapse;">

            <thead>
                <tr style="background-color: #e2e8f0;">
                    <th style="padding: 12px;">Número</th>
                    <th style="padding: 12px;">Cliente</th>
                    <th style="padding: 12px;">Data</th>
                    <th style="padding: 12px;">Valor</th>
                    <th style="padding: 12px;">Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="5" style="padding: 15px; text-align: center;">
                        Nenhum pedido registrado.
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

@endsection
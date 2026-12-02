@extends('layouts.app')

@section('titulo', 'Clientes - Order Flow')

@section('conteudo')

    <div class="card">

        <h2>Clientes</h2>

        <p>Gerenciamento dos clientes cadastrados.</p>

        <br>

        <button type="button">
            + Cadastrar Cliente
        </button>

        <br><br>

        <table style="width: 100%; border-collapse: collapse;">

            <thead>
                <tr style="background-color: #e2e8f0;">
                    <th style="padding: 12px;">Código</th>
                    <th style="padding: 12px;">Nome</th>
                    <th style="padding: 12px;">E-mail</th>
                    <th style="padding: 12px;">Telefone</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="4" style="padding: 15px; text-align: center;">
                        Nenhum cliente cadastrado.
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

@endsection
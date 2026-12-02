@extends('layouts.app')

@section('titulo', 'Alunos')

@section('conteudo')

<div class="container">

    <h1>Alunos</h1>

    <p>Gerenciamento dos alunos cadastrados no Studio Flow.</p>

    @include('components.alerta')

    <a href="{{ route('alunos.create') }}">
        Cadastrar novo aluno
    </a>

    <br><br>

    @if ($alunos->count() > 0)

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Objetivo físico</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($alunos as $aluno)
                    <tr>
                        <td>{{ $aluno->nome }}</td>
                        <td>{{ $aluno->cpf }}</td>
                        <td>{{ $aluno->objetivo_fisico }}</td>
                        <td>{{ $aluno->telefone }}</td>
                        <td>
                            <a href="{{ route('alunos.show', $aluno) }}">
                                Visualizar
                            </a>

                            |

                            <a href="{{ route('alunos.edit', $aluno) }}">
                                Editar
                            </a>

                            |

                            <form action="{{ route('alunos.destroy', $aluno) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Excluir
                                </button>

                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <br>

        {{ $alunos->links() }}

    @else

        <p>Nenhum aluno cadastrado ainda.</p>

    @endif

</div>

@endsection
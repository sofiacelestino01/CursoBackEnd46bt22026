<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index(): JsonResponse
    {
        $alunos = Aluno::orderBy('nome')->paginate(10);

        return response()->json($alunos);
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'max:14', 'unique:alunos,cpf'],
            'objetivo_fisico' => ['required', 'string', 'max:150'],
            'telefone' => ['required', 'string', 'max:20'],
            'restricoes_medicas' => ['nullable', 'string'],
        ]);

        $aluno = Aluno::create($dados);

        return response()->json([
            'mensagem' => 'Aluno cadastrado com sucesso!',
            'aluno' => $aluno,
        ], 201);
    }

    public function show(Aluno $aluno): JsonResponse
    {
        return response()->json($aluno);
    }

    public function update(Request $request, Aluno $aluno): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => [
                'required',
                'string',
                'max:14',
                'unique:alunos,cpf,' . $aluno->id,
            ],
            'objetivo_fisico' => ['required', 'string', 'max:150'],
            'telefone' => ['required', 'string', 'max:20'],
            'restricoes_medicas' => ['nullable', 'string'],
        ]);

        $aluno->update($dados);

        return response()->json([
            'mensagem' => 'Aluno atualizado com sucesso!',
            'aluno' => $aluno,
        ]);
    }

    public function destroy(Aluno $aluno): JsonResponse
    {
        if ($aluno->agendamentos()->exists()) {
            return response()->json([
                'mensagem' => 'Não é possível excluir um aluno que possui agendamentos.',
            ], 422);
        }

        $aluno->delete();

        return response()->json([
            'mensagem' => 'Aluno excluído com sucesso!',
        ]);
    }
}

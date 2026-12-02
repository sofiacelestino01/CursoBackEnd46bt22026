<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlunoController extends Controller
{
    public function index(): View
    {
        $alunos = Aluno::orderBy('nome')->paginate(10);

        return view('alunos.index', compact('alunos'));
    }

    public function create(): View
    {
        return view('alunos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'max:14', 'unique:alunos,cpf'],
            'objetivo_fisico' => ['required', 'string', 'max:150'],
            'telefone' => ['required', 'string', 'max:20'],
            'restricoes_medicas' => ['nullable', 'string'],
        ]);

        Aluno::create($dados);

        return redirect()
            ->route('alunos.index')
            ->with('sucesso', 'Aluno cadastrado com sucesso!');
    }

    public function show(Aluno $aluno): View
    {
        return view('alunos.show', compact('aluno'));
    }

    public function edit(Aluno $aluno): View
    {
        return view('alunos.edit', compact('aluno'));
    }

    public function update(Request $request, Aluno $aluno): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'max:14', 'unique:alunos,cpf,' . $aluno->id],
            'objetivo_fisico' => ['required', 'string', 'max:150'],
            'telefone' => ['required', 'string', 'max:20'],
            'restricoes_medicas' => ['nullable', 'string'],
        ]);

        $aluno->update($dados);

        return redirect()
            ->route('alunos.index')
            ->with('sucesso', 'Aluno atualizado com sucesso!');
    }

    public function destroy(Aluno $aluno): RedirectResponse
    {
        $aluno->delete();

        return redirect()
            ->route('alunos.index')
            ->with('sucesso', 'Aluno excluído com sucesso!');
    }
}
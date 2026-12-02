<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::orderBy('nome')->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:80', 'unique:categorias,nome'],
            'descricao' => ['nullable', 'string'],
        ]);

        Categoria::create($dados);

        return redirect()
            ->route('categorias.index')
            ->with('sucesso', 'Categoria cadastrada com sucesso!');
    }

    public function show(Categoria $categoria): View
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:80',
                'unique:categorias,nome,' . $categoria->id,
            ],
            'descricao' => ['nullable', 'string'],
        ]);

        $categoria->update($dados);

        return redirect()
            ->route('categorias.index')
            ->with('sucesso', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        // Impede excluir uma categoria que possui produtos cadastrados.
        if ($categoria->produtos()->exists()) {
            return redirect()
                ->route('categorias.index')
                ->with('erro', 'Não é possível excluir esta categoria porque existem produtos vinculados a ela.');
        }

        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('sucesso', 'Categoria excluída com sucesso!');
    }
}

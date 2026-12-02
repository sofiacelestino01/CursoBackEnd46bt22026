<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = Produto::with('categoria');

        if ($request->filled('busca')) {
            $consulta->where('nome', 'ilike', '%' . $request->busca . '%');
        }

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->tipo);
        }

        if ($request->filled('status')) {
            $consulta->where('status', $request->status);
        }

        $produtos = $consulta->orderBy('nome')->paginate(10)->withQueryString();

        return view('produtos.index', compact('produtos'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.create', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string'],
            'tipo' => ['required', 'in:PRODUTO,SERVICO'],
            'preco' => ['required', 'numeric', 'gt:0'],
            'status' => ['required', 'in:ATIVO,INATIVO'],
            'duracao_minutos' => ['nullable', 'required_if:tipo,SERVICO', 'integer', 'min:1'],
            'quantidade_estoque' => ['nullable', 'required_if:tipo,PRODUTO', 'integer', 'min:0'],
        ]);

        Produto::create($dados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto ou serviço cadastrado com sucesso!');
    }

    public function show(Produto $produto): View
    {
        $produto->load('categoria');

        return view('produtos.show', compact('produto'));
    }

    public function edit(Produto $produto): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string'],
            'tipo' => ['required', 'in:PRODUTO,SERVICO'],
            'preco' => ['required', 'numeric', 'gt:0'],
            'status' => ['required', 'in:ATIVO,INATIVO'],
            'duracao_minutos' => ['nullable', 'required_if:tipo,SERVICO', 'integer', 'min:1'],
            'quantidade_estoque' => ['nullable', 'required_if:tipo,PRODUTO', 'integer', 'min:0'],
        ]);

        $produto->update($dados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto ou serviço atualizado com sucesso!');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->agendamentos()->exists()) {
            return redirect()
                ->route('produtos.index')
                ->with('erro', 'Não é possível excluir um item que já está em agendamentos.');
        }

        $produto->delete();

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto ou serviço excluído com sucesso!');
    }
}
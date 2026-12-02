<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Aluno;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgendamentoController extends Controller
{
    public function index(): View
    {
        $agendamentos = Agendamento::with(['aluno', 'produtos'])
            ->orderByDesc('data_agendamento')
            ->orderBy('hora_inicio')
            ->paginate(10);

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create(): View
    {
        $alunos = Aluno::orderBy('nome')->get();

        $produtos = Produto::where('status', 'ATIVO')
            ->orderBy('nome')
            ->get();

        return view('agendamentos.create', compact('alunos', 'produtos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'aluno_id' => ['required', 'exists:alunos,id'],
            'profissional' => ['required', 'string', 'max:120'],
            'sala' => ['required', 'string', 'max:80'],
            'data_agendamento' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fim' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'produtos' => ['required', 'array', 'min:1'],
            'produtos.*' => ['required', 'integer', 'distinct', 'exists:produtos,id'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $this->verificarConflito($dados);

        $itens = Produto::whereIn('id', $dados['produtos'])
            ->where('status', 'ATIVO')
            ->get();

        if ($itens->count() !== count($dados['produtos'])) {
            throw ValidationException::withMessages([
                'produtos' => 'Selecione somente produtos e serviços ativos.',
            ]);
        }

        $valorTotal = $itens->sum('preco');

        DB::transaction(function () use ($dados, $itens, $valorTotal) {
            $agendamento = Agendamento::create([
                'aluno_id' => $dados['aluno_id'],
                'profissional' => $dados['profissional'],
                'sala' => $dados['sala'],
                'data_agendamento' => $dados['data_agendamento'],
                'hora_inicio' => $dados['hora_inicio'],
                'hora_fim' => $dados['hora_fim'],
                'valor_total' => $valorTotal,
                'status' => 'PENDENTE',
                'observacoes' => $dados['observacoes'] ?? null,
            ]);

            $vinculos = [];

            foreach ($itens as $item) {
                $vinculos[$item->id] = [
                    'quantidade' => 1,
                    'preco_unitario' => $item->preco,
                ];
            }

            $agendamento->produtos()->attach($vinculos);
        });

        return redirect()
            ->route('agendamentos.index')
            ->with('sucesso', 'Agendamento cadastrado com sucesso!');
    }

    public function show(Agendamento $agendamento): View
    {
        $agendamento->load(['aluno', 'produtos']);

        return view('agendamentos.show', compact('agendamento'));
    }

    public function edit(Agendamento $agendamento): View
    {
        $alunos = Aluno::orderBy('nome')->get();

        $produtos = Produto::where('status', 'ATIVO')
            ->orderBy('nome')
            ->get();

        $agendamento->load('produtos');

        return view('agendamentos.edit', compact(
            'agendamento',
            'alunos',
            'produtos'
        ));
    }

    public function update(Request $request, Agendamento $agendamento): RedirectResponse
    {
        $dados = $request->validate([
            'aluno_id' => ['required', 'exists:alunos,id'],
            'profissional' => ['required', 'string', 'max:120'],
            'sala' => ['required', 'string', 'max:80'],
            'data_agendamento' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fim' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'produtos' => ['required', 'array', 'min:1'],
            'produtos.*' => ['required', 'integer', 'distinct', 'exists:produtos,id'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $this->verificarConflito($dados, $agendamento->id);

        $itens = Produto::whereIn('id', $dados['produtos'])
            ->where('status', 'ATIVO')
            ->get();

        if ($itens->count() !== count($dados['produtos'])) {
            throw ValidationException::withMessages([
                'produtos' => 'Selecione somente produtos e serviços ativos.',
            ]);
        }

        $valorTotal = $itens->sum('preco');

        DB::transaction(function () use ($dados, $agendamento, $itens, $valorTotal) {
            $agendamento->update([
                'aluno_id' => $dados['aluno_id'],
                'profissional' => $dados['profissional'],
                'sala' => $dados['sala'],
                'data_agendamento' => $dados['data_agendamento'],
                'hora_inicio' => $dados['hora_inicio'],
                'hora_fim' => $dados['hora_fim'],
                'valor_total' => $valorTotal,
                'observacoes' => $dados['observacoes'] ?? null,
            ]);

            $vinculos = [];

            foreach ($itens as $item) {
                $vinculos[$item->id] = [
                    'quantidade' => 1,
                    'preco_unitario' => $item->preco,
                ];
            }

            $agendamento->produtos()->sync($vinculos);
        });

        return redirect()
            ->route('agendamentos.index')
            ->with('sucesso', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Agendamento $agendamento): RedirectResponse
    {
        $agendamento->update([
            'status' => 'CANCELADO',
        ]);

        return redirect()
            ->route('agendamentos.index')
            ->with('sucesso', 'Agendamento cancelado com sucesso!');
    }

    private function verificarConflito(array $dados, ?int $ignorarId = null): void
    {
        $conflito = Agendamento::where('data_agendamento', $dados['data_agendamento'])
            ->where('status', '!=', 'CANCELADO')
            ->where('hora_inicio', '<', $dados['hora_fim'])
            ->where('hora_fim', '>', $dados['hora_inicio'])
            ->where(function ($consulta) use ($dados) {
                $consulta->where('profissional', $dados['profissional'])
                    ->orWhere('sala', $dados['sala']);
            });

        if ($ignorarId !== null) {
            $conflito->where('id', '!=', $ignorarId);
        }

        if ($conflito->exists()) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'Esse horário já está ocupado pelo profissional ou pela sala selecionada.',
            ]);
        }
    }
}
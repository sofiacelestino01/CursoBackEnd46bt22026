<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class OrdemServicoController extends Controller
{
    public function index(Request $request)
    {
        $filtroStatus = (string) $request->query('status', '');
        $consulta = OrdemServico::with('equipamento');

        if ($filtroStatus !== '') {
            $consulta->where('status', strtoupper($filtroStatus));
        }

        return view('ordens.index', [
            'ordens' => $consulta->latest()->get(),
            'filtroAtivo' => $filtroStatus,
            'titulo' => 'Gestão de Ordens de Serviço'
        ]);
    }

    public function create()
    {
        return view('ordens.create', [
            'equipamentos' => Equipamento::orderBy('nome')->get(),
            'titulo' => 'Abertura de Chamado de Manutenção'
        ]);
    }

    public function store(Request $request)
    {
        $dados = $this->validar($request);

        $dados['codigo'] = 'OS-' . now()->format('YmdHis')
            . '-' . Str::upper(Str::random(4));

        $dados['data_abertura'] = now()->toDateString();
        $dados['status'] = 'ABERTA';

        OrdemServico::create($dados);

        return redirect()->route('ordens.index')
            ->with('mensagem_sucesso', 'Ordem de serviço registrada com sucesso!');
    }

    public function show(OrdemServico $ordem)
    {
        $ordem->load('equipamento');

        return view('ordens.show', [
            'ordem' => $ordem,
            'equipamento' => $ordem->equipamento,
            'titulo' => "Ficha da Ordem {$ordem->codigo}"
        ]);
    }

    public function edit(OrdemServico $ordem)
    {
        return view('ordens.edit', [
            'ordem' => $ordem,
            'equipamentos' => Equipamento::orderBy('nome')->get(),
            'titulo' => "Editar Ordem {$ordem->codigo}"
        ]);
    }

    public function update(Request $request, OrdemServico $ordem)
    {
        $ordem->update($this->validar($request, true));

        return redirect()->route('ordens.show', $ordem)
            ->with('mensagem_sucesso', 'Ordem de serviço atualizada com sucesso!');
    }

    public function destroy(OrdemServico $ordem)
    {
        $ordem->delete();

        return redirect()->route('ordens.index')
            ->with('mensagem_sucesso', 'Ordem de serviço removida com sucesso!');
    }

    private function validar(Request $request, bool $atualizacao = false): array
    {
        return $request->validate([
            'titulo' => 'required|string|min:5|max:255',
            'equipamento_id' => 'required|exists:equipamentos,id',
            'tipo' => 'required|in:PREVENTIVA,CORRETIVA,PREDITIVA',
            'prioridade' => 'required|in:BAIXA,MEDIA,ALTA,CRITICA',
            'tecnico' => 'required|string|max:255',
            'prazo_limite' => 'required|date',
            'status' => $atualizacao
                ? 'required|in:ABERTA,EM_ANDAMENTO,CONCLUIDA'
                : 'sometimes|in:ABERTA,EM_ANDAMENTO,CONCLUIDA'
        ]);
    }
}
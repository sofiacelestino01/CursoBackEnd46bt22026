<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;

final class EquipamentoController extends Controller
{
    public function index()
    {
        return view('equipamentos.index', [
            'equipamentos' => Equipamento::latest()->get(),
            'titulo' => 'Parque de Máquinas e Equipamentos Industriais'
        ]);
    }

    public function create()
    {
        return view('equipamentos.create', [
            'titulo' => 'Cadastrar Equipamento'
        ]);
    }

    public function store(Request $request)
    {
        Equipamento::create($this->validar($request));

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento cadastrado com sucesso!');
    }

    public function edit(Equipamento $equipamento)
    {
        return view('equipamentos.edit', [
            'equipamento' => $equipamento,
            'titulo' => 'Editar Equipamento'
        ]);
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        $equipamento->update($this->validar($request, $equipamento->id));

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento removido com sucesso!');
    }

    private function validar(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'tag' => 'required|string|max:255|unique:equipamentos,tag,' . $id,
            'nome' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'criticidade' => 'required|in:BAIXA,MEDIA,ALTA,CRITICA',
            'status' => 'required|in:OPERANDO,MANUTENCAO,PARADO'
        ]);
    }
}
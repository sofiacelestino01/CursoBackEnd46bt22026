<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;

final class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalEquipamentos' => Equipamento::count(),
            'equipamentosOperando' => Equipamento::where('status', 'OPERANDO')->count(),
            'ordensAbertas' => OrdemServico::where('status', 'ABERTA')->count(),
            'ordensCriticas' => OrdemServico::where('prioridade', 'CRITICA')
                ->where('status', '!=', 'CONCLUIDA')
                ->count(),
            'ultimasOrdens' => OrdemServico::with('equipamento')
                ->latest()
                ->take(3)
                ->get()
        ]);
    }
}

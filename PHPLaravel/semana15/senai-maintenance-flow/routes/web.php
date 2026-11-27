<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('equipamentos', EquipamentoController::class)
    ->except(['show']);

Route::resource('ordens', OrdemServicoController::class)
    ->parameters(['ordens' => 'ordem']);
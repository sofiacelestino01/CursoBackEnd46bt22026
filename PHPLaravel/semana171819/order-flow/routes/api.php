<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlunoController;

Route::apiResource('alunos', AlunoController::class);

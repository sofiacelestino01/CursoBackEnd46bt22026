<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard.index');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

Route::get('/produtos', function () {
    return view('produtos.index');
});

Route::get('/clientes', function () {
    return view('clientes.index');
});

Route::get('/pedidos', function () {
    return view('pedidos.index');
});
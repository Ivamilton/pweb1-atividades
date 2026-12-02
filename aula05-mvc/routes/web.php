<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema da Academia Energia';
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do plano de treino número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

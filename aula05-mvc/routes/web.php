<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/quem-somos', function () {
    return 'Sistema da Academia Energia';
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do plano de treino número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::fallback(function () {
    return response('Essa página não existe na Academia Energia.', 404);
});

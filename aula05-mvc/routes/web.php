<?php

use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');

Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/create', [ProdutoController::class, 'create'])->name('produtos.create');
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

Route::resource('matriculas', MatriculaController::class)
    ->where(['matricula' => '[0-9]+']);

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::get('/mensagem', function () {
    return response('Método não permitido. Use POST.', 405)
        ->header('Allow', 'POST');
});

Route::fallback(function () {
    return response('Essa página não existe na Academia Energia.', 404);
});

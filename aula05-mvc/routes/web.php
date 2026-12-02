<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');

Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/produtos', function () {
    $produtos = [
        ['nome' => 'Plano Mensal Energia', 'preco' => 49.90],
        ['nome' => 'Plano Trimestral Energia', 'preco' => 44.90],
        ['nome' => 'Plano Anual Energia', 'preco' => 39.90],
    ];

    return view('produtos.index', ['produtos' => $produtos]);
})->name('produtos.index');

Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do plano de treino número {$id}";
})->whereNumber('id');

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

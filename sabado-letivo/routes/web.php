<?php

use App\Domain\Academia\PlanoTrimestral;
use App\Http\Controllers\PlanoController;
use Illuminate\Support\Facades\Route;

Route::get('/sobre', function () {
    return 'Academia Boa Forma - planos mensal, trimestral e anual.';
})->name('sobre');

Route::get('/status', function () {
    return response()->json([
        'sistema' => 'Academia Boa Forma',
        'tema'    => 'Tema 07 - Academia',
        'autor'   => 'Ivamilton Junior',
        'versao'  => app()->version(),
    ]);
})->name('status');

Route::get('/simular/{mensalidade}', function (float $mensalidade) {
    $plano = new PlanoTrimestral('Simulacao Trimestral', $mensalidade);
    $total = number_format($plano->calcularValorTotal(), 2, ',', '.');

    return "Plano {$plano->getTipo()} ({$plano->getDuracaoMeses()} meses) sai por R$ {$total}.";
})->where('mensalidade', '[0-9]+(\.[0-9]+)?')->name('simular');

Route::get('/manutencao', function () {
    return response('Sistema em manutencao. Tente mais tarde.', 503);
})->name('manutencao');

Route::get('/inicio', function () {
    return redirect()->route('inicio');
})->name('inicio.redirect');

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Academia Boa Forma',
        'tema'    => 'Tema 07 - planos mensal, trimestral e anual',
    ]);
})->name('inicio');

Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');

Route::get('/planos/json', [PlanoController::class, 'json'])->name('planos.json');

Route::get('/planos/{indice}', [PlanoController::class, 'show'])
    ->whereNumber('indice')
    ->name('planos.show');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});

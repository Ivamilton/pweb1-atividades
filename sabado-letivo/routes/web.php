<?php

use App\Domain\Academia\PlanoTrimestral;
use App\Http\Controllers\PlanoController;
use Illuminate\Support\Facades\Route;

// R03 — Texto sobre o sistema
Route::get('/sobre', function () {
    return 'Academia Boa Forma — sistema de gerenciamento de planos de academia (mensal, trimestral e anual). Tema 07 | Programação Web I | IFCE';
})->name('sobre');

// R03 — Status do sistema em JSON
Route::get('/status', function () {
    return response()->json([
        'sistema' => 'Academia Boa Forma',
        'tema'    => 'Tema 07 — Academia',
        'autor'   => 'Ivamilton Junior',
        'versao'  => app()->version(),
    ]);
})->name('status');

// R03 — Simular plano trimestral com mensalidade informada na URL
Route::get('/simular/{mensalidade}', function (float $mensalidade) {
    $plano = new PlanoTrimestral('Simulação Trimestral', $mensalidade);
    $total = number_format($plano->calcularValorTotal(), 2, ',', '.');
    return "Plano {$plano->getTipo()} ({$plano->getDuracaoMeses()} meses) com mensalidade base R$ "
        . number_format($mensalidade, 2, ',', '.')
        . " sai por R$ {$total} (10% de desconto).";
})->where('mensalidade', '[0-9]+(\.[0-9]+)?')->name('simular');

// R03 — Manutenção (503)
Route::get('/manutencao', function () {
    return response('Sistema em manutenção. Tente mais tarde.', 503);
})->name('manutencao');

// R03 — Redirecionamento /inicio -> / (302)
Route::get('/inicio', function () {
    return redirect()->route('inicio');
})->name('inicio.redirect');

// R04 — Página inicial
Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Academia Boa Forma',
        'tema'    => 'Tema 07 — Gestão de planos de academia: mensal, trimestral e anual',
    ]);
})->name('inicio');

// R05 — Lista de planos (controller + view)
Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');

// R07 — JSON dos planos (deve vir ANTES de /planos/{indice})
Route::get('/planos/json', [PlanoController::class, 'json'])->name('planos.json');

// R08 — Formulário de cadastro
Route::get('/planos/novo', [PlanoController::class, 'create'])->name('planos.create');
Route::post('/planos',     [PlanoController::class, 'store'])->name('planos.store');

// R06 — Detalhe de um plano
Route::get('/planos/{indice}', [PlanoController::class, 'show'])
    ->whereNumber('indice')
    ->name('planos.show');

// R06 — Fallback: última rota do arquivo
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});

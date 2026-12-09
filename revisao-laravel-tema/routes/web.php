<?php

use App\Domain\Academia\PlanoTrimestral;
use App\Http\Controllers\PlanoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// T03 — Sobre com Route::view recebendo dados
Route::view('/sobre', 'sobre', [
    'sistema' => 'Academia Boa Forma',
    'tema'    => 'Tema 07 — Academia',
    'versao'  => '2.0',
])->name('sobre');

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

// T03 — Manutenção com Route::view e status 503
Route::view('/manutencao', 'manutencao', [], 503)->name('manutencao');

// T03 — Redirecionamento permanente (301) de endereço antigo para a lista
Route::permanentRedirect('/catalogo', '/planos');

// T04 — Contato com Route::match(['get', 'post'])
Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate(['mensagem' => 'required|min:10']);
        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

// T04 — Rota /eco com Route::any
Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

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

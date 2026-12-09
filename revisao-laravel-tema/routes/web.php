<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\InstrutorController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\PlanoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Páginas principais agrupadas pelo PaginaController
Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

// Views diretas e redirecionamentos
Route::view('/sobre', 'sobre', [
    'sistema' => 'Academia Boa Forma',
    'tema'    => 'Tema 07 — Academia',
    'versao'  => '2.0',
])->name('sobre');

Route::view('/manutencao', 'manutencao', [], 503)->name('manutencao');
Route::permanentRedirect('/catalogo', '/planos');

Route::get('/inicio', function () {
    return redirect()->route('inicio');
})->name('inicio.redirect');

// Status e eco
Route::get('/status', function () {
    return response()->json([
        'sistema' => 'Academia Boa Forma',
        'tema'    => 'Tema 07 — Academia',
        'autor'   => 'Ivamilton Junior',
        'versao'  => app()->version(),
    ]);
})->name('status');

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

// Grupo de rotas extras do PlanoController (json e simular)
Route::controller(PlanoController::class)
    ->prefix('planos')
    ->name('planos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::permanentRedirect('/planos/novo', '/planos/create');

Route::resource('planos', PlanoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['planos' => 'indice']);

// Resource somente leitura para instrutores
Route::resource('instrutores', InstrutorController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy'])
    ->parameters(['instrutores' => 'instrutor']);

// Área administrativa (prefix + name + controller)
Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

// Fallback: última rota do arquivo
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});

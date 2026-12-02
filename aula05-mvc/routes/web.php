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

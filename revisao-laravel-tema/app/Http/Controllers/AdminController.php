<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function painel(): View
    {
        $cadastrados = session('planos', []);
        $porTipo = array_count_values(array_column($cadastrados, 'tipo'));

        return view('admin.painel', compact('cadastrados', 'porTipo'));
    }

    public function limpar(): RedirectResponse
    {
        session()->forget('planos');

        return redirect()
            ->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}

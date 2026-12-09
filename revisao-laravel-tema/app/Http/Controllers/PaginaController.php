<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginaController extends Controller
{
    public function inicio(): View
    {
        return view('inicio', [
            'sistema' => 'Academia Boa Forma',
            'tema'    => 'Tema 07 — Gestão de planos de academia: mensal, trimestral e anual',
        ]);
    }

    public function contato(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $request->validate(['mensagem' => 'required|min:10']);
            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}

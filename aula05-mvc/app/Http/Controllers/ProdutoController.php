<?php

namespace App\Http\Controllers;

use App\Domain\PlanoAnual;
use App\Domain\PlanoMensal;
use App\Domain\PlanoTrimestral;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    private function planos(): array
    {
        return [
            new PlanoMensal('Musculação mensal', 89.90),
            new PlanoTrimestral('Força trimestral', 99.90),
            new PlanoAnual('Energia anual', 119.90),
            new PlanoMensal('Funcional mensal', 69.90),
        ];
    }

    private function produtos(): array
    {
        return array_merge($this->planos(), session('cadastrados', []));
    }

    public function index(): View
    {
        return view('produtos.index', ['produtos' => $this->produtos()]);
    }

    public function create(): View
    {
        return view('produtos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'preco' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:mensal,trimestral,anual',
        ]);

        $produto = match ($dados['tipo']) {
            'trimestral' => new PlanoTrimestral($dados['nome'], (float) $dados['preco']),
            'anual' => new PlanoAnual($dados['nome'], (float) $dados['preco']),
            default => new PlanoMensal($dados['nome'], (float) $dados['preco']),
        };

        $request->session()->push('cadastrados', $produto);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Plano cadastrado com sucesso!');
    }

    public function show(int $id): View
    {
        $indice = $id - 1;
        $produtos = $this->produtos();

        if ($indice < 0 || ! array_key_exists($indice, $produtos)) {
            abort(404);
        }

        return view('produtos.show', ['produto' => $produtos[$indice]]);
    }
}

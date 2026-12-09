<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Academia\Plano;
use App\Domain\Academia\PlanoAnual;
use App\Domain\Academia\PlanoMensal;
use App\Domain\Academia\PlanoTrimestral;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PlanoController extends Controller
{
    /**
     * Cria o objeto da filha certa a partir de um array de dados.
     * Usado tanto aqui quanto no cadastro (R08).
     */
    private function criar(array $dados): Plano
    {
        return match ($dados['tipo']) {
            'mensal'     => new PlanoMensal($dados['nome'], (float) $dados['precoBase']),
            'trimestral' => new PlanoTrimestral($dados['nome'], (float) $dados['precoBase']),
            'anual'      => new PlanoAnual($dados['nome'], (float) $dados['precoBase']),
        };
    }

    /**
     * Retorna a lista de planos: fixos + cadastrados na sessão.
     */
    private function itens(): array
    {
        $fixos = [
            new PlanoMensal('Plano Básico', 120.00),
            new PlanoTrimestral('Plano Fit', 110.00),
            new PlanoAnual('Plano Black', 100.00),
        ];

        // Os cadastrados no R08 ficam na sessão como arrays de dados.
        // Aqui cada array volta a ser um objeto.
        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('planos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    /** GET /planos — lista todos os planos */
    public function index(): View
    {
        return view('planos.index', ['planos' => $this->itens()]);
    }

    /** GET /planos/{indice} — detalhe de um plano */
    public function show(int $indice): View
    {
        $planos = $this->itens();

        if (! array_key_exists($indice, $planos)) {
            abort(404);
        }

        return view('planos.show', [
            'plano'  => $planos[$indice],
            'indice' => $indice,
        ]);
    }

    /** GET /planos/json — retorna todos os planos em JSON com paraArray() */
    public function json(): JsonResponse
    {
        $dados = array_map(
            fn (Plano $plano) => $plano->paraArray(),
            $this->itens()
        );

        return response()->json(array_values($dados));
    }

    /** GET /planos/novo — exibe formulário de cadastro */
    public function create(): View
    {
        return view('planos.create');
    }

    /** POST /planos — processa cadastro */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'tipo'      => 'required|in:mensal,trimestral,anual',
            'nome'      => 'required|string|min:3',
            'precoBase' => 'required|numeric',
        ]);

        try {
            $plano = $this->criar($dados); // a classe confere a regra de negócio (> 0)
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['precoBase' => $e->getMessage()])->withInput();
        }

        session()->push('planos', $dados); // guarda os DADOS (array), não o objeto

        return redirect()
            ->route('planos.index')
            ->with('sucesso', "{$plano->getNome()} ({$plano->getTipo()}) cadastrado com sucesso!");
    }

    /** GET /planos/{indice}/simular/{quantidade?} — simula valor para uma quantidade */
    public function simular(Request $request, int $indice, float $quantidade = 1): View|JsonResponse
    {
        $plano = $this->itens()[$indice] ?? abort(404);
        $total = round($plano->calcularValorTotal() * $quantidade, 2);

        if ($request->query('formato') === 'json') {
            return response()->json([
                'plano'      => $plano->getNome(),
                'tipo'       => $plano->getTipo(),
                'quantidade' => $quantidade,
                'total'      => $total,
            ]);
        }

        return view('planos.simular', compact('plano', 'indice', 'quantidade', 'total'));
    }
}

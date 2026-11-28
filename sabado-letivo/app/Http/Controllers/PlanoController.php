<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Academia\Plano;
use App\Domain\Academia\PlanoAnual;
use App\Domain\Academia\PlanoMensal;
use App\Domain\Academia\PlanoTrimestral;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PlanoController extends Controller
{
    private function criar(array $dados): Plano
    {
        return match ($dados['tipo']) {
            'mensal'     => new PlanoMensal($dados['nome'], (float) $dados['precoBase']),
            'trimestral' => new PlanoTrimestral($dados['nome'], (float) $dados['precoBase']),
            'anual'      => new PlanoAnual($dados['nome'], (float) $dados['precoBase']),
        };
    }

    private function itens(): array
    {
        return [
            new PlanoMensal('Plano Basico', 120.00),
            new PlanoTrimestral('Plano Fit', 110.00),
            new PlanoAnual('Plano Black', 100.00),
        ];
    }

    public function index(): View
    {
        return view('planos.index', ['planos' => $this->itens()]);
    }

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

    public function json(): JsonResponse
    {
        $dados = array_map(
            fn (Plano $plano) => $plano->paraArray(),
            $this->itens()
        );

        return response()->json(array_values($dados));
    }
}

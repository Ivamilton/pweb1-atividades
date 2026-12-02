<?php

namespace App\Http\Controllers;

use App\Domain\Aluno;
use Illuminate\Contracts\View\View;

class PaginaController extends Controller
{
    public function inicio(): View
    {
        $matriculas = session('matriculas', []);
        $receitaMensal = array_sum(array_map(
            static function (Aluno $aluno): float {
                $plano = $aluno->getPlano();

                return $plano->calcularValorTotal() / $plano->getDuracaoMeses();
            },
            $matriculas
        ));

        return view('inicio', [
            'totalAlunos' => count($matriculas),
            'receitaMensal' => round($receitaMensal, 2),
            'totalPlanos' => 3,
        ]);
    }

    public function sobre(): View
    {
        return view('sobre');
    }

    public function contato(): View
    {
        return view('contato');
    }
}

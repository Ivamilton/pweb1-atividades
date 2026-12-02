<?php

namespace App\Http\Controllers;

use App\Domain\Aluno;
use App\Domain\PlanoAnual;
use App\Domain\PlanoMensal;
use App\Domain\PlanoTrimestral;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    public function index(Request $request): View
    {
        return view('matriculas.index', [
            'matriculas' => $request->session()->get('matriculas', []),
        ]);
    }

    public function create(): View
    {
        return view('matriculas.create', ['tipoPlano' => 'mensal']);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->dadosValidados($request);
        $request->session()->push('matriculas', $this->criarAluno($dados));

        return redirect()->route('matriculas.index')
            ->with('sucesso', 'Matrícula cadastrada com sucesso!');
    }

    public function show(string $matricula, Request $request): View
    {
        return view('matriculas.show', [
            'aluno' => $this->buscarAluno($matricula, $request),
        ]);
    }

    public function edit(string $matricula, Request $request): View
    {
        $aluno = $this->buscarAluno($matricula, $request);

        return view('matriculas.edit', [
            'aluno' => $aluno,
            'indice' => (int) $matricula,
            'tipoPlano' => strtolower($aluno->getPlano()->getTipo()),
        ]);
    }

    public function update(Request $request, string $matricula): RedirectResponse
    {
        $indice = $this->validarIndice($matricula);
        $dados = $this->dadosValidados($request, $indice);
        $matriculas = $request->session()->get('matriculas', []);
        $matriculas[$indice] = $this->criarAluno($dados);
        $request->session()->put('matriculas', array_values($matriculas));

        return redirect()->route('matriculas.index')
            ->with('sucesso', 'Matrícula atualizada com sucesso!');
    }

    public function destroy(string $matricula, Request $request): RedirectResponse
    {
        $indice = $this->validarIndice($matricula);
        $this->buscarAluno($matricula, $request);
        $matriculas = $request->session()->get('matriculas', []);
        unset($matriculas[$indice]);
        $request->session()->put('matriculas', array_values($matriculas));

        return redirect()->route('matriculas.index')
            ->with('sucesso', 'Matrícula excluída com sucesso!');
    }

    private function dadosValidados(Request $request, ?int $ignorar = null): array
    {
        return $request->validate([
            'nome' => 'required|min:3',
            'cpf' => [
                'required',
                'string',
                'regex:/^(?:\d{11}|\d{3}\.\d{3}\.\d{3}-\d{2})$/',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $ignorar): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $cpf = preg_replace('/\D/', '', $value);
                    foreach ($request->session()->get('matriculas', []) as $indice => $aluno) {
                        if ($indice !== $ignorar && $aluno->getCpf() === $cpf) {
                            $fail('Este CPF já possui matrícula.');

                            return;
                        }
                    }
                },
            ],
            'tipo_plano' => 'required|in:mensal,trimestral,anual',
        ]);
    }

    private function criarAluno(array $dados): Aluno
    {
        $plano = match ($dados['tipo_plano']) {
            'trimestral' => new PlanoTrimestral('Plano Trimestral Academia Energia', 99.90),
            'anual' => new PlanoAnual('Plano Anual Academia Energia', 119.90),
            default => new PlanoMensal('Plano Mensal Academia Energia', 89.90),
        };

        return new Aluno($dados['nome'], $dados['cpf'], $plano);
    }

    private function buscarAluno(string $matricula, Request $request): Aluno
    {
        $indice = $this->validarIndice($matricula);
        $aluno = $request->session()->get('matriculas', [])[$indice] ?? null;

        if (! $aluno instanceof Aluno) {
            abort(404);
        }

        return $aluno;
    }

    private function validarIndice(string $matricula): int
    {
        if (! ctype_digit($matricula)) {
            abort(404);
        }

        return (int) $matricula;
    }
}

<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

class Academia
{
    private string $nome;

    private array $alunos = [];

    public function __construct(string $nome)
    {
        if (trim($nome) === '') {
            throw new Exception('O nome da academia não pode ser vazio.');
        }
        $this->nome = trim($nome);
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getAlunos(): array
    {
        return $this->alunos;
    }

    public function adicionarAluno(Aluno $aluno): void
    {
        foreach ($this->alunos as $existente) {
            if ($existente->getCpf() === $aluno->getCpf()) {
                throw new Exception('Já existe um aluno cadastrado com este CPF.');
            }
        }
        $this->alunos[] = $aluno;
    }

    public function calcularReceitaMensal(): float
    {
        $total = 0.0;
        foreach ($this->alunos as $aluno) {
            $plano = $aluno->getPlano();
            $total += $plano->calcularValorTotal() / $plano->getDuracaoMeses();
        }

        return round($total, 2);
    }

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'totalAlunos' => count($this->alunos),
            'receitaMensal' => $this->calcularReceitaMensal(),
            'alunos' => array_map(
                static fn (Aluno $aluno): array => $aluno->paraArray(),
                $this->alunos
            ),
        ];
    }
}

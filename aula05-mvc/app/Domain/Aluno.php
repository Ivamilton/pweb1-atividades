<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

class Aluno
{
    private string $nome;

    private string $cpf;

    private Plano $plano;

    private array $treinos = [];

    public function __construct(string $nome, string $cpf, Plano $plano)
    {
        if (trim($nome) === '') {
            throw new Exception('O nome do aluno não pode ser vazio.');
        }

        if (! self::validarCpf($cpf)) {
            throw new Exception('CPF inválido. Use o formato 000.000.000-00 (11 dígitos).');
        }

        $this->nome = trim($nome);
        $this->cpf = preg_replace('/\D/', '', $cpf);
        $this->plano = $plano;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function getCpfFormatado(): string
    {
        return substr($this->cpf, 0, 3).'.'.substr($this->cpf, 3, 3).'.'
            .substr($this->cpf, 6, 3).'-'.substr($this->cpf, 9, 2);
    }

    public function getPlano(): Plano
    {
        return $this->plano;
    }

    public function getTreinos(): array
    {
        return $this->treinos;
    }

    public function adicionarTreino(Treino $treino): void
    {
        if (count($this->treinos) >= 6) {
            throw new Exception('Um aluno pode ter no máximo 6 treinos.');
        }

        foreach ($this->treinos as $existente) {
            if ($existente->getDiaSemana() === $treino->getDiaSemana()) {
                throw new Exception("Já existe um treino na {$treino->getDiaSemana()} para este aluno.");
            }
        }

        $this->treinos[] = $treino;
    }

    public function calcularCargaHorariaSemanal(): int
    {
        return array_sum(array_map(
            static fn (Treino $treino): int => $treino->getDuracaoMinutos(),
            $this->treinos
        ));
    }

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'cpf' => $this->getCpfFormatado(),
            'plano' => $this->plano->paraArray(),
            'treinos' => array_map(
                static fn (Treino $treino): array => $treino->paraArray(),
                $this->treinos
            ),
            'cargaHorariaSemanal' => $this->calcularCargaHorariaSemanal(),
        ];
    }

    private static function validarCpf(string $cpf): bool
    {
        return strlen(preg_replace('/\D/', '', $cpf)) === 11;
    }
}

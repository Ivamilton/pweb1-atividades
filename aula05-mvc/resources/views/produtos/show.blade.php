@extends('layouts.app')

@section('titulo', $produto->getNome())

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Detalhes do Plano</h2>
            <p class="page-subtitle">Resumo da modalidade e dos valores contratados.</p>
        </div>
        <a href="{{ route('produtos.index') }}" class="btn btn-primary">Voltar aos Planos</a>
    </div>

    <div class="aluno-card">
        <div class="aluno-card-header">
            <div class="aluno-profile">
                <div class="avatar-circle" aria-hidden="true">P</div>
                <div class="aluno-info">
                    <h3>{{ $produto->getNome() }}</h3>
                    <span>Plano {{ $produto->getTipo() }}</span>
                </div>
            </div>
            <span class="badge badge-{{ strtolower($produto->getTipo()) }}">{{ $produto->getTipo() }}</span>
        </div>

        <div class="aluno-meta-grid">
            <div class="meta-item">
                <span>Preço Mensal</span>
                <strong>R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }}</strong>
            </div>
            <div class="meta-item">
                <span>Duração Contratual</span>
                <strong>{{ $produto->getDuracaoMeses() }} {{ $produto->getDuracaoMeses() === 1 ? 'mês' : 'meses' }}</strong>
            </div>
            <div class="meta-item">
                <span>Valor Total</span>
                <strong>R$ {{ number_format($produto->calcularValorTotal(), 2, ',', '.') }}</strong>
            </div>
            <div class="meta-item">
                <span>Custo Efetivo / Mês</span>
                <strong class="valor-mensal">R$ {{ number_format($produto->calcularValorTotal() / $produto->getDuracaoMeses(), 2, ',', '.') }}</strong>
            </div>
        </div>
    </div>
@endsection

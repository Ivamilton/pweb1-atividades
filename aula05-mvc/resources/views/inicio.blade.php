@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Painel Geral de Controle</h2>
            <p class="page-subtitle">Visão executiva das matrículas, contratos e receita do estabelecimento.</p>
        </div>
    </div>

    <div class="cards-grid">
        <div class="stat-card">
            <div class="stat-info">
                <span>Alunos Matriculados</span>
                <div class="stat-value">{{ $totalAlunos }}</div>
                <div class="stat-sub">Cadastros ativos nesta sessão</div>
            </div>
            <div class="stat-icon icon-blue" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Receita Mensal Estimada</span>
                <div class="stat-value">R$ {{ number_format($receitaMensal, 2, ',', '.') }}</div>
                <div class="stat-sub">Rateio proporcional por mês</div>
            </div>
            <div class="stat-icon icon-emerald" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Planos Ofertados</span>
                <div class="stat-value">{{ $totalPlanos }}</div>
                <div class="stat-sub">Mensal, trimestral e anual</div>
            </div>
            <div class="stat-icon icon-amber" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="banner">
        <div class="banner-content">
            <h3>Administração Rápida de Atividades</h3>
            <p>Gerencie as matrículas e acompanhe os planos da FitBoa Viagem em um só lugar.</p>
        </div>
        <div class="banner-actions">
            <a href="{{ route('matriculas.create') }}" class="btn btn-primary">Novo Aluno</a>
            <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Ver Planos</a>
        </div>
    </div>
@endsection

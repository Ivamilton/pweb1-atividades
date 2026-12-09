@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
<style>
    .error-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: var(--shadow-sm);
        max-width: 560px;
        margin: 2rem auto;
    }

    .error-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: #fef2f2;
        color: var(--danger);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
    }

    .error-code {
        font-size: 3.75rem;
        font-weight: 800;
        color: var(--text-main);
        line-height: 1;
        letter-spacing: -0.04em;
        margin-bottom: 0.5rem;
    }

    .error-card h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.5rem;
    }

    .error-card p {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }
</style>

<div class="error-card">
    <div class="error-icon">
        <svg class="icon-svg" style="width:32px;height:32px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
    </div>
    <div class="error-code">404</div>
    <h2>Página não encontrada</h2>
    <p>A rota solicitada não existe ou foi movida neste sistema.</p>
    <a href="{{ route('inicio') }}" class="btn btn-dark">
        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        <span>Voltar para o início</span>
    </a>
</div>
@endsection

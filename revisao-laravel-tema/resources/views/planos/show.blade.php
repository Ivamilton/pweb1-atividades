@extends('layouts.app')

@section('titulo', $plano->getNome())

@section('conteudo')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 1.5rem;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .back-link:hover { color: var(--text-main); }

    .detalhe-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        max-width: 720px;
        margin: 0 auto;
    }

    .detalhe-header {
        background: linear-gradient(135deg, var(--bg-dark) 0%, var(--bg-dark-alt) 100%);
        color: #ffffff;
        padding: 2rem 2.25rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .detalhe-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detalhe-header h2 {
        font-size: 1.55rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .detalhe-tipo {
        display: inline-block;
        margin-top: 0.35rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #93c5fd;
    }

    .detalhe-body {
        padding: 2rem 2.25rem;
    }

    .info-list {
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        overflow: hidden;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .info-row:last-child { border-bottom: none; }

    .info-label {
        color: var(--text-muted);
        font-size: 0.88rem;
        font-weight: 500;
    }

    .info-value {
        font-weight: 600;
        color: var(--text-main);
        text-align: right;
    }

    .preco-destaque {
        margin-top: 1.5rem;
        background: var(--bg-page);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 1.35rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .preco-destaque .label {
        color: var(--text-muted);
        font-size: 0.88rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .preco-destaque .valor {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--accent);
        letter-spacing: -0.02em;
    }
</style>

<a href="{{ route('planos.index') }}" class="back-link">
    <svg class="icon-svg" style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"/>
        <polyline points="12 19 5 12 12 5"/>
    </svg>
    <span>Voltar para a lista</span>
</a>

<div class="detalhe-card">
    <div class="detalhe-header">
        <div class="detalhe-icon">
            @if ($plano->getTipo() === 'Mensal')
                <svg class="icon-svg" style="width:26px;height:26px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            @elseif ($plano->getTipo() === 'Trimestral')
                <svg class="icon-svg" style="width:26px;height:26px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            @else
                <svg class="icon-svg" style="width:26px;height:26px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            @endif
        </div>
        <div>
            <h2>{{ $plano->getNome() }}</h2>
            <span class="detalhe-tipo">Modalidade: {{ $plano->getTipo() }}</span>
        </div>
    </div>

    <div class="detalhe-body">
        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Mensalidade base</span>
                <span class="info-value">R$ {{ number_format($plano->getPrecoBase(), 2, ',', '.') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Duração</span>
                <span class="info-value">{{ $plano->getDuracaoMeses() }} {{ $plano->getDuracaoMeses() === 1 ? 'mês' : 'meses' }}</span>
            </div>
            @if (method_exists($plano, 'getDesconto'))
                <div class="info-row">
                    <span class="info-label">Desconto aplicado</span>
                    <span class="info-value">{{ (int) ($plano->getDesconto() * 100) }}%</span>
                </div>
            @endif
            <div class="info-row">
                <span class="info-label">Classe de domínio</span>
                <span class="info-value">{{ class_basename($plano) }}</span>
            </div>
        </div>

        <div class="preco-destaque">
            <span class="label">Valor total calculado</span>
            <span class="valor">R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}</span>
        </div>

        <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle);">
            <p style="font-size: 0.9rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.65rem;">Simular quantidade:</p>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                <a href="{{ route('planos.simular', ['indice' => $indice, 'quantidade' => 1]) }}" style="padding: 0.45rem 0.9rem; border-radius: var(--radius-sm); background: var(--accent-soft); color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.88rem;">1x</a>
                <a href="{{ route('planos.simular', ['indice' => $indice, 'quantidade' => 2]) }}" style="padding: 0.45rem 0.9rem; border-radius: var(--radius-sm); background: var(--accent-soft); color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.88rem;">2x</a>
                <a href="{{ route('planos.simular', ['indice' => $indice, 'quantidade' => 5]) }}" style="padding: 0.45rem 0.9rem; border-radius: var(--radius-sm); background: var(--accent-soft); color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.88rem;">5x</a>
            </div>
        </div>
    </div>
</div>
@endsection

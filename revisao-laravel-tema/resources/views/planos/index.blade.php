@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.75rem;
    }

    .page-header h2 {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }

    .page-header p {
        font-size: 0.9rem;
        color: var(--text-muted);
    }

    .planos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1.35rem;
    }

    .plano-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .plano-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: #cbd5e1;
    }

    .plano-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .plano-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--bg-dark);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tipo-badge {
        display: inline-block;
        background: var(--accent-soft);
        color: var(--accent);
        border: 1px solid #bfdbfe;
        padding: 0.2rem 0.65rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .plano-title {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .plano-title a {
        color: var(--text-main);
        text-decoration: none;
    }

    .plano-title a:hover { color: var(--accent); }

    .plano-meta {
        color: var(--text-muted);
        font-size: 0.885rem;
        margin-bottom: 1.35rem;
    }

    .plano-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid var(--border-subtle);
        gap: 0.75rem;
    }

    .preco-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-light);
        font-weight: 600;
    }

    .preco-valor {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }

    .vazio {
        grid-column: 1 / -1;
        background: var(--bg-surface);
        border: 1px dashed #cbd5e1;
        border-radius: var(--radius-md);
        text-align: center;
        padding: 3rem 1.5rem;
        color: var(--text-muted);
    }
</style>

<div class="page-header">
    <div>
        <h2>Planos da Academia</h2>
        <p>Planos disponíveis com cálculo polimórfico do valor total</p>
    </div>
    <a href="{{ route('planos.create') }}" class="btn btn-primary">
        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        <span>Cadastrar plano</span>
    </a>
</div>

<div class="planos-grid">
    @forelse ($planos as $indice => $plano)
        <article class="plano-card">
            <div>
                <div class="plano-top">
                    <div class="plano-icon">
                        @if ($plano->getTipo() === 'Mensal')
                            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        @elseif ($plano->getTipo() === 'Trimestral')
                            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        @else
                            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                        @endif
                    </div>
                    <span class="tipo-badge">{{ $plano->getTipo() }}</span>
                </div>

                <h3 class="plano-title">
                    <a href="{{ route('planos.show', $indice) }}">{{ $plano->getNome() }}</a>
                </h3>
                <p class="plano-meta">
                    Mensalidade base: R$ {{ number_format($plano->getPrecoBase(), 2, ',', '.') }} ·
                    Duração: {{ $plano->getDuracaoMeses() }} {{ $plano->getDuracaoMeses() === 1 ? 'mês' : 'meses' }}
                </p>
            </div>

            <div class="plano-footer">
                <div>
                    <div class="preco-label">Valor total</div>
                    <div class="preco-valor">R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}</div>
                </div>
                <a href="{{ route('planos.show', $indice) }}" class="btn btn-outline">
                    <span>Detalhes</span>
                    <svg class="icon-svg" style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </article>
    @empty
        <div class="vazio">Nenhum plano cadastrado até o momento.</div>
    @endforelse
</div>
@endsection

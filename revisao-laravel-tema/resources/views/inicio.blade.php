@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
<style>
    .hero {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #334155 100%);
        color: #ffffff;
        padding: 3.25rem 2.5rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2.25rem;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .hero::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.3) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #f8fafc;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        margin-bottom: 1.15rem;
    }

    .hero h2 {
        font-size: 2.1rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 0.75rem;
    }

    .hero p {
        font-size: 1.05rem;
        color: #cbd5e1;
        max-width: 620px;
        margin-bottom: 1.75rem;
    }

    .hero-actions {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
    }

    .section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 1rem;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.25rem;
    }

    .card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 1.65rem;
        box-shadow: var(--shadow-sm);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .card-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--accent-soft);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.4rem;
    }

    .card p {
        color: var(--text-muted);
        font-size: 0.9rem;
    }
</style>

<section class="hero">
    <div class="hero-badge">
        <svg class="icon-svg" style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
        </svg>
        <span>Sistema de Gestão de Academia</span>
    </div>
    <h2>{{ $sistema }}</h2>
    <p>{{ $tema }}</p>
    <div class="hero-actions">
        <a href="{{ route('planos.index') }}" class="btn btn-primary">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="8" y1="6" x2="21" y2="6"/>
                <line x1="8" y1="12" x2="21" y2="12"/>
                <line x1="8" y1="18" x2="21" y2="18"/>
                <line x1="3" y1="6" x2="3.01" y2="6"/>
                <line x1="3" y1="12" x2="3.01" y2="12"/>
                <line x1="3" y1="18" x2="3.01" y2="18"/>
            </svg>
            <span>Explorar planos</span>
        </a>
        <a href="{{ route('planos.create') }}" class="btn btn-outline">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Novo plano</span>
        </a>
    </div>
</section>

<h3 class="section-title">Modalidades de planos disponíveis</h3>

<div class="cards">
    <div class="card">
        <div class="card-icon">
            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <h3>Plano Mensal</h3>
        <p>Flexibilidade total mês a mês, sem fidelidade e com valor integral da mensalidade.</p>
    </div>

    <div class="card">
        <div class="card-icon">
            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <h3>Plano Trimestral</h3>
        <p>Contrato de 3 meses com 10% de desconto automático sobre o valor total.</p>
    </div>

    <div class="card">
        <div class="card-icon">
            <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
        </div>
        <h3>Plano Anual</h3>
        <p>Melhor custo-benefício para 12 meses de treino com 20% de desconto garantido.</p>
    </div>
</div>
@endsection

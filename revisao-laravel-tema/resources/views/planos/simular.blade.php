@extends('layouts.app')

@section('titulo', 'Simulação — ' . $plano->getNome())

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 680px; margin: 0 auto;">
    <a href="{{ route('planos.show', $indice) }}" style="display: inline-block; margin-bottom: 1rem; color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
        &larr; Voltar para o plano
    </a>

    <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-main);">Simulação: {{ $plano->getNome() }}</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.25rem;">
        Modalidade: <strong>{{ $plano->getTipo() }}</strong> ({{ $plano->getDuracaoMeses() }} {{ $plano->getDuracaoMeses() === 1 ? 'mês' : 'meses' }})
    </p>

    <div style="border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; background: var(--bg-page);">
        <p style="margin-bottom: 0.45rem;"><strong>Valor unitário do plano:</strong> R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}</p>
        <p style="margin-bottom: 0.45rem;"><strong>Quantidade simulada:</strong> {{ $quantidade }}</p>
        <p style="font-size: 1.35rem; font-weight: 800; color: var(--accent); margin-top: 0.75rem;">
            Total: R$ {{ number_format($total, 2, ',', '.') }}
        </p>
    </div>

    <p style="margin-top: 1.25rem; font-size: 0.9rem;">
        <a href="{{ route('planos.simular', ['indice' => $indice, 'quantidade' => $quantidade]) }}?formato=json" target="_blank" style="color: var(--accent); text-decoration: none;">
            Ver esta simulação em JSON
        </a>
    </p>
</div>
@endsection

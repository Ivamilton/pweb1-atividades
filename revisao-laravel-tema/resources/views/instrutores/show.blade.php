@extends('layouts.app')

@section('titulo', $instrutor['nome'])

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 680px; margin: 0 auto;">
    <a href="{{ route('instrutores.index') }}" style="display: inline-block; margin-bottom: 1rem; color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
        &larr; Voltar para Instrutores
    </a>

    <h2 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-main);">{{ $instrutor['nome'] }}</h2>

    <div style="border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; background: var(--bg-page);">
        <p style="margin-bottom: 0.45rem;"><strong>Especialidade:</strong> {{ $instrutor['especialidade'] }}</p>
        <p style="margin-bottom: 0.45rem;"><strong>CREF:</strong> {{ $instrutor['cref'] }}</p>
        <p><strong>Turno de atendimento:</strong> {{ $instrutor['turno'] }}</p>
    </div>
</div>
@endsection

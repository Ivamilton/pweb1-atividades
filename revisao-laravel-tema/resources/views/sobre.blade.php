@extends('layouts.app')

@section('titulo', 'Sobre')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 760px; margin: 0 auto;">
    <h2 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-main);">Sobre a {{ $sistema }}</h2>
    <p style="color: var(--text-muted); margin-bottom: 1rem;">
        Sistema de gerenciamento de planos de academia (mensal, trimestral e anual) desenvolvido para a disciplina
        de Programação Web I no IFCE Campus Boa Viagem.
    </p>
    <p style="color: var(--text-muted); font-size: 0.92rem;">
        <strong>Tema:</strong> {{ $tema }} &bull;
        <strong>Versão:</strong> {{ $versao }}
    </p>
</div>
@endsection

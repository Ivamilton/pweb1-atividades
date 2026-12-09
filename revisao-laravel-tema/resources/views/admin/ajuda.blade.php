@extends('layouts.app')

@section('titulo', 'Ajuda do Painel')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 720px; margin: 0 auto;">
    <a href="{{ route('admin.painel') }}" style="display: inline-block; margin-bottom: 1rem; color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
        &larr; Voltar ao Painel
    </a>
    <h2 style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-main);">Ajuda do Painel Administrativo</h2>
    <p style="color: var(--text-muted);">
        O painel exibe a quantidade de planos adicionados pelo formulário nesta sessão e permite limpá-los sem afetar os 3 planos fixos do sistema.
    </p>
</div>
@endsection

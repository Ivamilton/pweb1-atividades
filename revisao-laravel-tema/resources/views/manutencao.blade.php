@extends('layouts.app')

@section('titulo', 'Manutenção')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2.25rem; box-shadow: var(--shadow-sm); max-width: 640px; margin: 0 auto; text-align: center;">
    <h2 style="font-size: 1.5rem; margin-bottom: 0.65rem; color: var(--danger);">Sistema em manutenção</h2>
    <p style="color: var(--text-muted);">
        Estamos realizando ajustes programados na Academia Boa Forma. Tente novamente mais tarde.
    </p>
</div>
@endsection

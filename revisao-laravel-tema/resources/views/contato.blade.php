@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 640px; margin: 0 auto;">
    <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-main);">Contato — Academia Boa Forma</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.25rem; font-size: 0.92rem;">
        Envie sua dúvida ou sugestão sobre nossos planos e horários.
    </p>

    <form method="POST" action="{{ route('contato') }}" style="display: flex; flex-direction: column; gap: 0.9rem;">
        @csrf
        <label style="display: flex; flex-direction: column; gap: 0.35rem; font-weight: 600; font-size: 0.92rem; color: var(--text-main);">
            Mensagem
            <textarea name="mensagem" rows="4" style="padding: 0.65rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); font-family: inherit; font-size: 0.95rem;">{{ old('mensagem') }}</textarea>
        </label>
        @error('mensagem')
            <small style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</small>
        @enderror

        <button type="submit" style="align-self: flex-start; padding: 0.6rem 1.25rem; border: none; border-radius: var(--radius-sm); background: var(--accent); color: #ffffff; font-weight: 600; cursor: pointer;">
            Enviar mensagem
        </button>
    </form>
</div>
@endsection

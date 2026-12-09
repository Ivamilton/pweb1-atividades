@extends('layouts.app')

@section('titulo', 'Painel Administrativo')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 720px; margin: 0 auto;">
    <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-main);">Painel da Academia Boa Forma</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.92rem;">
        Área administrativa (resumo dos planos cadastrados na sessão atual).
    </p>

    <div style="border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; background: var(--bg-page); margin-bottom: 1.5rem;">
        <p style="font-size: 1.05rem; margin-bottom: 0.75rem;">
            <strong>Total de planos cadastrados na sessão:</strong> {{ count($cadastrados) }}
        </p>

        @if (count($porTipo) > 0)
            <ul style="padding-left: 1.25rem; color: var(--text-muted);">
                @foreach ($porTipo as $tipo => $qtd)
                    <li><strong>{{ ucfirst($tipo) }}:</strong> {{ $qtd }}</li>
                @endforeach
            </ul>
        @else
            <p style="color: var(--text-muted); font-size: 0.9rem;">Nenhum plano extra cadastrado nesta sessão.</p>
        @endif
    </div>

    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <form method="POST" action="{{ route('admin.limpar') }}">
            @csrf
            <button type="submit" style="padding: 0.6rem 1.2rem; border: none; border-radius: var(--radius-sm); background: var(--danger); color: #ffffff; font-weight: 600; cursor: pointer;">
                Limpar cadastros
            </button>
        </form>

        <a href="{{ route('admin.ajuda') }}" style="color: var(--accent); text-decoration: none; font-weight: 500; font-size: 0.92rem;">
            Ajuda do painel
        </a>
    </div>
</div>
@endsection

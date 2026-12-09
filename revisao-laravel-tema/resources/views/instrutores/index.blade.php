@extends('layouts.app')

@section('titulo', 'Instrutores')

@section('conteudo')
<div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); max-width: 780px; margin: 0 auto;">
    <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-main);">Instrutores da Academia Boa Forma</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.92rem;">
        Equipe de profissionais que acompanham os treinos dos alunos.
    </p>

    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.85rem;">
        @foreach ($instrutores as $id => $instrutor)
            <li style="border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
                <div>
                    <strong style="color: var(--text-main); font-size: 1.05rem;">{{ $instrutor['nome'] }}</strong>
                    <p style="color: var(--text-muted); font-size: 0.88rem;">{{ $instrutor['especialidade'] }} &bull; Turno: {{ $instrutor['turno'] }}</p>
                </div>
                <a href="{{ route('instrutores.show', $id) }}" style="padding: 0.45rem 0.9rem; border-radius: var(--radius-sm); background: var(--accent-soft); color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.88rem;">
                    Ver perfil
                </a>
            </li>
        @endforeach
    </ul>
</div>
@endsection

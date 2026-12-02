@extends('layouts.app')

@section('titulo', 'Método não permitido')

@section('conteudo')
    <div class="error-404-container">
        <div class="error-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            HTTP 405 — Method Not Allowed
        </div>
        <h2>Método Não Permitido</h2>
        <p class="error-description">Esta rota aceita somente POST.</p>
        <a href="{{ route('contato') }}" class="btn btn-primary">Voltar</a>
    </div>
@endsection

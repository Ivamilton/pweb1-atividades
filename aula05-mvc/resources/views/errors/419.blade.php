@extends('layouts.app')

@section('titulo', 'Sessão expirada')

@section('conteudo')
    <div class="error-404-container">
        <div class="error-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            HTTP 419 — Page Expired
        </div>
        <h2>Sessão Expirada</h2>
        <p class="error-description">A solicitação não passou pela validação de segurança. Atualize o formulário e tente novamente.</p>
        <a href="{{ route('inicio') }}" class="btn btn-primary">Retornar ao Início</a>
    </div>
@endsection

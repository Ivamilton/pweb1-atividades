@extends('layouts.app')

@section('titulo', 'Cadastrar Plano')

@section('conteudo')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 1.5rem;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .back-link:hover { color: var(--text-main); }

    .form-wrapper {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-header { margin-bottom: 1.5rem; }

    .form-header h2 {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }

    .form-header p {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .form-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 2rem;
        box-shadow: var(--shadow-md);
    }

    .form-group { margin-bottom: 1.25rem; }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.45rem;
        color: var(--text-main);
        font-size: 0.9rem;
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 0.68rem 0.95rem;
        border: 1px solid #cbd5e1;
        border-radius: var(--radius-sm);
        font-size: 0.95rem;
        color: var(--text-main);
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    input:focus, select:focus {
        outline: none;
        border-color: var(--bg-dark);
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
    }

    small.error-msg {
        color: var(--danger);
        font-size: 0.82rem;
        font-weight: 500;
        display: block;
        margin-top: 0.35rem;
    }

    .has-error input, .has-error select {
        border-color: var(--danger);
    }
</style>

<div class="form-wrapper">
    <a href="{{ route('planos.index') }}" class="back-link">
        <svg class="icon-svg" style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        <span>Voltar para a lista</span>
    </a>

    <div class="form-header">
        <h2>Cadastrar novo plano</h2>
        <p>Escolha a modalidade, dê um nome ao plano e informe o preço-base mensal.</p>
    </div>

    <div class="form-card">
        <form action="{{ route('planos.store') }}" method="POST">
            @csrf

            <div class="form-group {{ $errors->has('tipo') ? 'has-error' : '' }}">
                <label for="tipo">Modalidade do Plano</label>
                <select name="tipo" id="tipo">
                    <option value="">Selecione uma modalidade...</option>
                    <option value="mensal"     @selected(old('tipo') === 'mensal')>Mensal (1 mês — sem desconto)</option>
                    <option value="trimestral" @selected(old('tipo') === 'trimestral')>Trimestral (3 meses — 10% de desconto)</option>
                    <option value="anual"      @selected(old('tipo') === 'anual')>Anual (12 meses — 20% de desconto)</option>
                </select>
                @error('tipo') <small class="error-msg">{{ $message }}</small> @enderror
            </div>

            <div class="form-group {{ $errors->has('nome') ? 'has-error' : '' }}">
                <label for="nome">Nome do Plano</label>
                <input type="text" id="nome" name="nome"
                       value="{{ old('nome') }}" placeholder="Ex.: Plano Família">
                @error('nome') <small class="error-msg">{{ $message }}</small> @enderror
            </div>

            <div class="form-group {{ $errors->has('precoBase') ? 'has-error' : '' }}">
                <label for="precoBase">Preço-base mensal (R$)</label>
                <input type="text" id="precoBase" name="precoBase"
                       value="{{ old('precoBase') }}" placeholder="Ex.: 120.00">
                @error('precoBase') <small class="error-msg">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <span>Cadastrar plano</span>
            </button>
        </form>
    </div>
</div>
@endsection

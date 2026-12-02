@extends('layouts.app')

@section('titulo', 'Cadastrar plano')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Cadastro de Novo Plano</h2>
            <p class="page-subtitle">Informe a modalidade e o valor mensal para cadastrar um plano.</p>
        </div>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('produtos.store') }}">
            @csrf

            <div class="form-group">
                <label for="nome">Nome do plano:</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Exemplo: Plano Funcional">
                @error('nome')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="preco">
                    Preço mensal:
                    <span class="label-hint">(em reais)</span>
                </label>
                <input type="text" id="preco" name="preco" inputmode="decimal" value="{{ old('preco') }}" placeholder="89.90">
                @error('preco')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="tipo">Modalidade de Plano:</label>
                <select id="tipo" name="tipo">
                    <option value="mensal" @selected(old('tipo', 'mensal') === 'mensal')>Plano Mensal</option>
                    <option value="trimestral" @selected(old('tipo') === 'trimestral')>Plano Trimestral — 10% de desconto</option>
                    <option value="anual" @selected(old('tipo') === 'anual')>Plano Anual — 20% de desconto</option>
                </select>
                @error('tipo')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('produtos.index') }}" class="btn btn-cancel">Cancelar</a>
                <button type="submit" class="btn btn-primary">Concluir Cadastro</button>
            </div>
        </form>
    </div>
@endsection

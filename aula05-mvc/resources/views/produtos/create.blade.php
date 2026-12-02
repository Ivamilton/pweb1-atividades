@extends('layouts.app')

@section('titulo', 'Cadastrar plano')

@section('conteudo')
    <h1>Cadastrar plano</h1>
    <form method="POST" action="{{ route('produtos.store') }}" class="formulario">
        @csrf
        <label for="nome">Nome do plano</label>
        <input id="nome" name="nome" value="{{ old('nome') }}">
        @error('nome')
            <p class="erro">{{ $message }}</p>
        @enderror

        <label for="preco">Preço mensal (R$)</label>
        <input id="preco" name="preco" inputmode="decimal" value="{{ old('preco') }}">
        @error('preco')
            <p class="erro">{{ $message }}</p>
        @enderror

        <label for="tipo">Modalidade</label>
        <select id="tipo" name="tipo">
            <option value="mensal" @selected(old('tipo', 'mensal') === 'mensal')>Mensal</option>
            <option value="trimestral" @selected(old('tipo') === 'trimestral')>Trimestral (10% de desconto)</option>
            <option value="anual" @selected(old('tipo') === 'anual')>Anual (20% de desconto)</option>
        </select>
        @error('tipo')
            <p class="erro">{{ $message }}</p>
        @enderror

        <button class="botao" type="submit">Cadastrar</button>
    </form>
@endsection

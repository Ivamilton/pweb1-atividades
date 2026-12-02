@extends('layouts.app')

@section('titulo', $produto->getNome())

@section('conteudo')
    <h1>{{ $produto->getNome() }}</h1>
    <dl>
        <dt>Modalidade</dt>
        <dd>{{ $produto->getTipo() }}</dd>
        <dt>Preço mensal</dt>
        <dd>R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }}</dd>
        <dt>Duração</dt>
        <dd>{{ $produto->getDuracaoMeses() }} meses</dd>
        <dt>Valor total</dt>
        <dd>R$ {{ number_format($produto->calcularValorTotal(), 2, ',', '.') }}</dd>
    </dl>
    <a href="{{ route('produtos.index') }}">Voltar aos planos</a>
@endsection

@extends('layouts.app')

@section('titulo', $plano->getNome())

@section('conteudo')
    <h1>{{ $plano->getNome() }}</h1>
    <p>Tipo: {{ $plano->getTipo() }}</p>
    <p>Duracao: {{ $plano->getDuracaoMeses() }} meses</p>
    @foreach ([1, 3, 12] as $meses)
        <p>{{ $meses }} mes(es): R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}</p>
    @endforeach
    <a href="{{ route('planos.index') }}">Voltar aos planos</a>
@endsection

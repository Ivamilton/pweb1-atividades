@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <h1>Planos da academia</h1>
    <ul>
        @forelse ($planos as $plano)
            <li>{{ $plano->getNome() }} ({{ $plano->getTipo() }}): R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}</li>
        @empty
            <li>Nenhum plano cadastrado.</li>
        @endforelse
    </ul>
@endsection

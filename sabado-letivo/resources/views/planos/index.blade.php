@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <h1>Planos da academia</h1>
    <ul>
        @forelse ($planos as $indice => $plano)
            <li>
                <a href="{{ route('planos.show', $indice) }}">{{ $plano->getNome() }}</a>
                ({{ $plano->getTipo() }}): R$ {{ number_format($plano->calcularValorTotal(), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum plano cadastrado.</li>
        @endforelse
    </ul>
@endsection

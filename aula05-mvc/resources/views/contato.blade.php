@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Contato</h2>
            <p class="page-subtitle">Fale com a equipe FitBoa Viagem.</p>
        </div>
    </div>

    <div class="aluno-card">
        <p>E-mail: contato@fitboaviagem.com.br</p>
        <p>Telefone: (88) 99999-0000</p>
        <p><a href="{{ route('sobre') }}">Sobre a FitBoa Viagem</a></p>
    </div>
@endsection

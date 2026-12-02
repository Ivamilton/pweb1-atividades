@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <section class="destaque">
        <p class="sobretitulo">Seu próximo passo começa aqui</p>
        <h1>Mais movimento, mais energia.</h1>
        <p>Treinos pensados para acompanhar seu ritmo e ajudar você a evoluir com saúde.</p>
        <a class="botao" href="{{ route('sobre') }}">Conheça a academia</a>
    </section>
@endsection

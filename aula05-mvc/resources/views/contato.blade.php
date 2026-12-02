@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <p>Fale com a equipe da Academia Energia pelo e-mail contato@academiaenergia.com.br ou pelo telefone (88) 99999-0000.</p>
    <p><a href="{{ route('sobre') }}">Sobre a academia</a></p>
@endsection
